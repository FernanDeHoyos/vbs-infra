<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class QuoteController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $returnTo = route('home').'#cotizacion';

        if ($request->filled('website')) {
            return redirect()->to($returnTo)->with('quote_error', 'La solicitud no se pudo procesar. Puedes escribirnos por WhatsApp.');
        }

        $input = array_filter(
            $request->only('name', 'email', 'service', 'description', 'consent'),
            'is_string',
        );
        $validator = Validator::make($input, [
            'name' => ['required', 'string', 'max:100', 'not_regex:/[\r\n]/'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'service' => ['required', Rule::in(array_keys(config('vbs-content.services')))],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'consent' => ['accepted'],
        ], [
            'required' => 'Completa este campo.',
            'name.not_regex' => 'Escribe el nombre en una sola línea.',
            'email.email' => 'Escribe un correo válido.',
            'service.in' => 'Selecciona un servicio de la lista.',
            'description.min' => 'Describe el proyecto en al menos 10 caracteres.',
            'max' => 'Usa como máximo :max caracteres.',
            'consent.accepted' => 'Autoriza el uso de tus datos para continuar.',
        ]);

        if ($validator->fails()) {
            return redirect()->to($returnTo)->withInput($input)->withErrors($validator, 'quote');
        }

        $fields = config('vbs-content.quote_extra_fields');
        $extra = Validator::make($request->only('details'), [
            'details' => ['sometimes', 'array:'.implode(',', array_keys($fields))],
            'details.*' => ['nullable', 'string', 'max:300'],
        ]);

        if ($extra->fails()) {
            return redirect()->to($returnTo)->withInput($input + [
                'details' => array_filter((array) $request->input('details'), 'is_string'),
            ])->withErrors($extra, 'quote');
        }

        $input['details'] = $extra->validated()['details'] ?? [];
        $recipient = config('vbs.quote.recipient');

        if (! filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return redirect()->to($returnTo)->withInput($input)
                ->with('quote_error', 'El envío por correo no está disponible. Puedes solicitar tu cotización por WhatsApp.');
        }

        $body = "Nombre: {$input['name']}\nCorreo: {$input['email']}\n"
            ."Servicio: {$input['service']}\n\n{$input['description']}";

        foreach ($fields as $key => $label) {
            if (filled($input['details'][$key] ?? null)) {
                $body .= "\n\n{$label}: {$input['details'][$key]}";
            }
        }

        try {
            $sent = Mail::mailer(config('vbs.quote.mailer'))->raw($body, function (Message $message) use ($recipient, $input) {
                $message->to($recipient)->replyTo($input['email'])->subject('Nueva solicitud de cotización VBS');
            });
        } catch (TransportExceptionInterface $exception) {
            logger()->warning('No se pudo enviar una cotización de VBS.', ['type' => $exception::class]);
            $sent = null;
        }

        if ($sent === null) {
            return redirect()->to($returnTo)->withInput($input)
                ->with('quote_error', 'No pudimos enviar tu solicitud. Intenta de nuevo o escríbenos por WhatsApp.');
        }

        return redirect()->to($returnTo)->with('quote_success', 'Tu solicitud fue enviada. VBS te responderá al correo indicado.');
    }
}
