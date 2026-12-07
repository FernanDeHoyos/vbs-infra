#!/usr/bin/env bash
set -euo pipefail

: "${HOSTINGER_SITE_URL:?Falta la variable HOSTINGER_SITE_URL}"
: "${HOSTINGER_SSH_HOST:?Falta la variable HOSTINGER_SSH_HOST}"
: "${HOSTINGER_SSH_PORT:?Falta la variable HOSTINGER_SSH_PORT}"
: "${HOSTINGER_SSH_USER:?Falta la variable HOSTINGER_SSH_USER}"
: "${HOSTINGER_SSH_FINGERPRINT:?Falta la huella ED25519 de Hostinger}"
: "${HOSTINGER_SSH_PRIVATE_KEY:?Falta el secreto HOSTINGER_SSH_PRIVATE_KEY}"

domain="${HOSTINGER_SITE_URL#https://}"
domain="${domain%/}"
if [[ "$HOSTINGER_SITE_URL" != https://* || ! "$domain" =~ ^[A-Za-z0-9][A-Za-z0-9.-]*\.[A-Za-z0-9]+$ ||
      ! "$HOSTINGER_SSH_HOST" =~ ^[A-Za-z0-9][A-Za-z0-9.-]*$ ||
      ! "$HOSTINGER_SSH_USER" =~ ^[A-Za-z0-9_-]+$ ||
      ! "$HOSTINGER_SSH_PORT" =~ ^[1-9][0-9]{0,4}$ ]] || (( HOSTINGER_SSH_PORT > 65535 )); then
    echo 'Revisa la URL HTTPS del sitio y los datos de acceso SSH.' >&2
    exit 1
fi

id="${GITHUB_SHA:?}-${GITHUB_RUN_ID:?}-${GITHUB_RUN_ATTEMPT:?}"
[[ "$id" =~ ^[a-f0-9]{40}-[0-9]+-[0-9]+$ ]] || exit 1

umask 077
scratch="$(mktemp -d)"
trap 'rm -rf -- "$scratch"' EXIT
printf '%s\n' "$HOSTINGER_SSH_PRIVATE_KEY" > "$scratch/key"
unset HOSTINGER_SSH_PRIVATE_KEY

ssh-keyscan -T 10 -t ed25519 -p "$HOSTINGER_SSH_PORT" "$HOSTINGER_SSH_HOST" > "$scratch/known_hosts" 2>/dev/null
fingerprint="$(ssh-keygen -E sha256 -lf "$scratch/known_hosts" | awk '{ print $2 }' | sort -u)"
if [[ "$fingerprint" != "$HOSTINGER_SSH_FINGERPRINT" ]]; then
    echo 'La huella SSH recibida no coincide con la configurada en hPanel.' >&2
    exit 1
fi

remote="$HOSTINGER_SSH_USER@$HOSTINGER_SSH_HOST"
ssh_options=(-o BatchMode=yes -o StrictHostKeyChecking=yes -o IdentitiesOnly=yes -o ConnectTimeout=15
    -o "UserKnownHostsFile=$scratch/known_hosts" -i "$scratch/key")

if ! ssh "${ssh_options[@]}" -p "$HOSTINGER_SSH_PORT" "$remote" \
    "test -s ~/domains/$domain/vbs-app/.env && test -f ~/domains/$domain/public_html/index.php && test -r ~/domains/$domain/vbs-app/storage/app/public/mvp/logo.webp"; then
    echo 'Instala y configura el ZIP inicial de VBS en el dominio indicado antes de activar el despliegue.' >&2
    exit 1
fi

tar -czf "$scratch/release.tgz" --exclude='bootstrap/cache/*' \
    app artisan bootstrap config database/migrations routes resources/views vendor public/build public/images \
    public/css/filament public/js/filament public/fonts/filament scripts/hostinger/front-controller.php

scp "${ssh_options[@]}" -P "$HOSTINGER_SSH_PORT" "$scratch/release.tgz" \
    "$remote:domains/$domain/.vbs-$id.tgz"

ssh "${ssh_options[@]}" -p "$HOSTINGER_SSH_PORT" "$remote" \
    "bash -s -- $domain $id" < scripts/hostinger/release.sh
