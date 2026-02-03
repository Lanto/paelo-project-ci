<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .header { background: #4a90e2; color: white; padding: 20px; text-align: center; }
        .content { max-width: 600px; margin: 0 auto; padding: 20px; }
        .footer { background: #f5f5f5; padding: 20px; text-align: center; font-size: 12px; }
        .button { display: inline-block; padding: 10px 20px; background: #4a90e2; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <table width="100%" cellpadding="0" cellspacing="0" border="0">
            <tr>
                {{-- Logo Paelo à gauche --}}
                <td width="30%" align="left" valign="middle">
                    <div style="background: white; padding: 8px 12px; border-radius: 6px; display: inline-block; box-shadow: 0 2px 4px rgba(0,0,0,0.15);">
                        <img src="{{ url('assets/images/favicon-paelo.png') }}" alt="Paelo" style="max-height: 45px; width: auto; display: block; margin: 0 auto;">
                        <div style="font-size: 9px; color: #357abd; font-weight: 600; margin: 4px 0 0 0; text-align: center; text-transform: uppercase; letter-spacing: 0.5px;">PAELO</div>
                    </div>
                </td>
                
                {{-- Titre au centre --}}
                <td width="40%" align="center" valign="middle" style="padding: 0 10px;">
                    <h1 style="margin: 0; font-size: 20px; font-weight: 600; line-height: 1.3; color: white;">@yield('header-title')</h1>
                </td>
                
                {{-- Logo company à droite --}}
                <td width="30%" align="right" valign="middle">
                    @if(isset($user) && $user->company && $user->company->logo && Storage::exists('public/' . $user->company->logo))
                        {{-- Section personnalisable pour le logo de la compagnie --}}
                        <div style="background: white; padding: 8px 12px; border-radius: 6px; display: inline-block; box-shadow: 0 2px 4px rgba(0,0,0,0.15);">
                            <img src="{{ url('storage/' . $user->company->logo) }}" alt="{{$user->company->name}}" style="max-height: 45px; width: auto; display: block; margin: 0 auto;">
                            <div style="font-size: 9px; color: #357abd; font-weight: 600; margin: 4px 0 0 0; text-align: center; text-transform: uppercase; letter-spacing: 0.5px;">{{$user->company->name}}</div>
                        </div>
                    @endif
                </td>
            </tr>
        </table>
    </div>
    @yield('content')

    <div class="footer">
        <p>© {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.</p>
        <p>
            <small>
                {{ __("other.si_vous_ne_souhaiter_plus_recevoir_nos_emails") }} ,
                <a href="{{ url('/unsubscribe?email=' . $user->email) }}" style="color: #666;">
                    {{ __("other.cliquer_ici_pour_vous_desabonner") }}
                </a>
            </small>
        </p>
    </div>
</body>
</html>