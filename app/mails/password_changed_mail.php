<?php
$emailSafe = htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8');
$firstNameSafe = htmlspecialchars($firstName ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Votre mot de passe a été modifié</title>
</head>
<body style="margin:0; padding:0; background-color:#f7f5f1; font-family:Arial, Helvetica, sans-serif; color:#1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f7f5f1; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px; background:#fffdfa; border-radius:18px; overflow:hidden; box-shadow:0 10px 30px rgba(36, 32, 26, 0.08);">
                    
                    <tr>
                        <td style="padding:32px 32px 16px 32px; background:linear-gradient(135deg, #eff6ff 0%, #fdf2f8 100%);">
                            <div style="display:inline-block; padding:10px 14px; border-radius:12px; background:#111827; color:#ffffff; font-size:18px; font-weight:700;">
                                Kanbanio
                            </div>
                            <h1 style="margin:20px 0 0 0; font-size:26px; line-height:1.3; color:#111827;">
                                Votre mot de passe a bien été modifié
                            </h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px 0; font-size:16px; line-height:1.7;">
                                Bonjour<?php echo $firstNameSafe !== '' ? ' ' . $firstNameSafe : ''; ?>,
                            </p>

                            <p style="margin:0 0 16px 0; font-size:16px; line-height:1.7;">
                                Nous vous confirmons que le mot de passe de votre compte Kanbanio associé à l’adresse
                                <strong><?php echo $emailSafe; ?></strong> a été modifié avec succès.
                            </p>

                            <p style="margin:0 0 16px 0; font-size:16px; line-height:1.7;">
                                Cette notification vous est envoyée à titre de sécurité.
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:24px 0; background:#f9fafb; border:1px solid #e5e7eb; border-radius:14px;">
                                <tr>
                                    <td style="padding:20px;">
                                        <p style="margin:0 0 10px 0; font-size:15px; font-weight:700; color:#111827;">
                                            Vous êtes à l’origine de cette modification ?
                                        </p>
                                        <p style="margin:0; font-size:14px; line-height:1.7; color:#4b5563;">
                                            Aucune action supplémentaire n’est nécessaire.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:24px 0; background:#fff7ed; border:1px solid #fed7aa; border-radius:14px;">
                                <tr>
                                    <td style="padding:20px;">
                                        <p style="margin:0 0 10px 0; font-size:15px; font-weight:700; color:#111827;">
                                            Vous n’êtes pas à l’origine de cette action ?
                                        </p>
                                        <p style="margin:0; font-size:14px; line-height:1.7; color:#4b5563;">
                                            Nous vous recommandons de réinitialiser immédiatement votre mot de passe et de nous contacter rapidement.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 12px 0; font-size:15px; line-height:1.7; color:#6b7280;">
                                Cet email a été envoyé automatiquement par Kanbanio. Merci de ne pas y répondre directement.
                            </p>

                            <p style="margin:0; font-size:15px; line-height:1.7; color:#6b7280;">
                                Contact : <a href="mailto:kabanio.app@gmail.com" style="color:#111827; text-decoration:none;">kabanio.app@gmail.com</a>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:20px 32px; border-top:1px solid #f1f5f9; color:#9ca3af; font-size:13px; line-height:1.6;">
                            © <?php echo date('Y'); ?> Kanbanio. Tous droits réservés.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>