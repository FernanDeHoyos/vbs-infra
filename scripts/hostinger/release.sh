#!/usr/bin/env bash
set -euo pipefail

domain="${1:?Falta el dominio}"
id="${2:?Falta el identificador de la versión}"
release_pattern='^[a-f0-9]{40}-[0-9]+-[0-9]+$'
[[ "$domain" =~ ^[A-Za-z0-9][A-Za-z0-9.-]*\.[A-Za-z0-9]+$ && "$id" =~ $release_pattern ]] || exit 1

site="$HOME/domains/$domain"
state="$site/.vbs-deploy"
public="$site/public_html"
package="$site/.vbs-$id.tgz"
release="$state/releases/$id"
current="$state/current"
backup="$state/index-$id.bak"
next_index="$public/.vbs-index-$id"
next_pointer="$state/current-$id"
previous=''
switched=0

cleanup() {
    local status=$? rollback_failed=0
    set +e
    if (( status != 0 && switched )); then
        if [[ -n "$previous" ]]; then
            printf '%s\n' "$previous" > "$next_pointer" &&
                mv -f -- "$next_pointer" "$current" || rollback_failed=1
        else
            rm -f -- "$current" || rollback_failed=1
        fi
        mv -f -- "$backup" "$public/index.php" || rollback_failed=1
        if (( rollback_failed )); then
            echo 'No se pudo restaurar completamente la versión anterior. Se conservaron los archivos para recuperar el sitio desde hPanel.' >&2
            exit "$status"
        fi
        echo 'Falló la comprobación. Se restauró la versión anterior.' >&2
    fi
    rm -f -- "$package" "$next_index" "$next_pointer" "$backup"
    if (( status != 0 )); then
        rm -f -- "$public/build/manifest-$id.json"
        rm -rf -- "$release"
    fi
    exit "$status"
}

test -r "$package"
test -s "$site/vbs-app/.env"
test -f "$public/index.php"
mkdir -p -- "$state/releases" "$public/build" "$public/images"
mkdir -- "$release"
trap cleanup EXIT
trap 'exit 1' HUP INT TERM

if [[ -f "$current" ]]; then
    IFS= read -r previous < "$current"
    [[ "$previous" =~ $release_pattern && -d "$state/releases/$previous" ]]
fi

tar -xzf "$package" -C "$release"
mkdir -p -- "$release/bootstrap/cache"
if [[ ! -r "$release/composer.json" ]]; then
    echo 'El paquete de VBS no contiene composer.json. Publica de nuevo desde una versión actualizada del repositorio.' >&2
    exit 1
fi
test -r "$release/vendor/autoload.php"
test -r "$release/public/build/manifest.json"

ln -s -- "$site/vbs-app/.env" "$release/.env"
ln -s -- "$site/vbs-app/storage" "$release/storage"
php "$release/artisan" cms:deploy

# Conserva los archivos con hash que todavía puede usar la versión anterior.
rsync -a --exclude='/manifest.json' -- "$release/public/build/" "$public/build/"
rsync -a -- "$release/public/images/" "$public/images/"
for assets in css js fonts; do
    mkdir -p -- "$public/$assets/filament"
    rsync -a -- "$release/public/$assets/filament/" "$public/$assets/filament/"
done
cp -- "$release/public/build/manifest.json" "$public/build/manifest-$id.json"
cp -- "$public/index.php" "$backup"
cp -- "$release/scripts/hostinger/front-controller.php" "$next_index"
printf '%s\n' "$id" > "$next_pointer"

switched=1
mv -f -- "$next_index" "$public/index.php"
mv -f -- "$next_pointer" "$current"

for path in / /proyectos /up; do
    if ! curl --fail --silent --show-error --retry 2 --max-time 15 \
        -D - -o /dev/null "https://$domain$path?deploy=$id" |
        tr -d '\r' | grep -Fxi "X-VBS-Release: $id" > /dev/null; then
        echo "No se pudo verificar la versión publicada en $path." >&2
        exit 1
    fi
done

# Retira únicamente las versiones de esta automatización que ya no están activas.
for directory in "$state/releases/"*; do
    candidate="${directory##*/}"
    if [[ -d "$directory" && ! -L "$directory" && "$candidate" =~ $release_pattern &&
          "$candidate" != "$id" && "$candidate" != "$previous" ]]; then
        rm -rf -- "$directory" || printf 'No se pudo limpiar la versión %s\n' "$candidate" >&2
    fi
done

printf 'Versión verificada: %s\nSitio: https://%s\n' "$id" "$domain"
