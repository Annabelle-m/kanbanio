<?php
$resetLinkSafe = htmlspecialchars($resetLink ?? '', ENT_QUOTES, 'UTF-8');
$emailSafe = htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réinitialisation du mot de passe</title>
</head>
<body style="margin:0; padding:0; background-color:#f7f5f1; font-family:Arial, Helvetica, sans-serif; color:#1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f7f5f1; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px; background:#fffdfa; border-radius:18px; overflow:hidden; box-shadow:0 10px 30px rgba(36, 32, 26, 0.08);">

                    <!-- HEADER -->
                    <tr>
                        <td style="padding:32px 32px 16px 32px; background:linear-gradient(135deg, #eff6ff 0%, #fdf2f8 100%);">
                            <div style="display:inline-block; padding:10px 14px; border-radius:12px; background:#111827; color:#ffffff; font-size:18px; font-weight:700;">
                                Kanbanio
                            </div>
                            <h1 style="margin:20px 0 0 0; font-size:26px; color:#111827;">
                                Réinitialisation de votre mot de passe
                            </h1>
                        </td>
                    </tr>

                    <!-- BODY -->
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px 0; font-size:16px;">
                                Bonjour,
                            </p>

                            <p style="margin:0 0 16px 0; font-size:16px; line-height:1.6;">
                                Une demande de réinitialisation de mot de passe a été effectuée pour votre compte Kanbanio associé à l’adresse :
                                <strong><?php echo $emailSafe; ?></strong>
                            </p>

                            <p style="margin:0 0 24px 0; font-size:16px; line-height:1.6;">
                                Cliquez sur le bouton ci-dessous pour définir un nouveau mot de passe :
                            </p>

                            <!-- BUTTON -->
                            <table role="presentation" cellspacing="0" cellpadding="0" style="margin:24px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="<?php echo $resetLinkSafe; ?>"
                                           style="display:inline-block; padding:14px 22px; border-radius:10px; background:#111827; color:#ffffff; text-decoration:none; font-weight:600;">
                                            Réinitialiser mon mot de passe
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 16px 0; font-size:15px; line-height:1.6; color:#6b7280;">
                                Ce lien est valable pendant une durée limitée pour des raisons de sécurité.
                            </p>

                            <p style="margin:0 0 16px 0; font-size:15px; line-height:1.6;">
                                Si vous n’êtes pas à l’origine de cette demande, vous pouvez ignorer cet email en toute sécurité.
                            </p>

                            <!-- INFO BOX -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:24px 0; background:#f9fafb; border:1px solid #e5e7eb; border-radius:12px;">
                                <tr>
                                    <td style="padding:18px;">
                                        <p style="margin:0 0 8px 0; font-weight:700;">
                                            Sécurité de votre compte
                                        </p>
                                        <p style="margin:0; font-size:14px; color:#4b5563;">
                                            Kanbanio ne vous demandera jamais votre mot de passe par email.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 10px 0; font-size:14px; color:#6b7280;">
                                Besoin d’aide ?
                            </p>

                            <p style="margin:0; font-size:14px; color:#6b7280;">
                                Contact : <a href="mailto:kabanio.app@gmail.com" style="color:#111827;">kabanio.app@gmail.com</a>
                            </p>
                        </td>
                    </tr>

                    <!-- FOOTER -->
                    <tr>
                        <td style="padding:20px 32px; border-top:1px solid #f1f5f9; color:#9ca3af; font-size:13px;">
                            © <?php echo date('Y'); ?> Kanbanio. Tous droits réservés.
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>