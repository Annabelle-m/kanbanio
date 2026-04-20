<?php
$firstNameSafe = htmlspecialchars($firstName ?? '', ENT_QUOTES, 'UTF-8');
$emailSafe = htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Compte supprimé</title>
</head>
<body style="margin:0; padding:0; background-color:#f7f5f1; font-family:Arial, Helvetica, sans-serif; color:#1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f7f5f1; padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px; background:#fffdfa; border-radius:18px; overflow:hidden; box-shadow:0 10px 30px rgba(36, 32, 26, 0.08);">
                    <tr>
                        <td style="padding:32px 32px 16px 32px; background:linear-gradient(135deg, #fff7ed 0%, #fef2f2 100%);">
                            <div style="display:inline-block; padding:10px 14px; border-radius:12px; background:#111827; color:#ffffff; font-size:18px; font-weight:700; letter-spacing:0.02em;">
                                Kanbanio
                            </div>
                            <h1 style="margin:20px 0 0 0; font-size:26px; line-height:1.3; color:#111827;">
                                Confirmation de suppression de compte
                            </h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px 0; font-size:16px; line-height:1.7;">
                                Bonjour <?php echo $firstNameSafe !== '' ? $firstNameSafe : ' '; ?>,
                            </p>

                            <p style="margin:0 0 16px 0; font-size:16px; line-height:1.7;">
                                Nous vous confirmons que votre compte Kanbanio associé à l’adresse
                                <strong><?php echo $emailSafe; ?></strong> a bien été supprimé.
                            </p>

                            <p style="margin:0 0 16px 0; font-size:16px; line-height:1.7;">
                                Votre accès à la plateforme n’est désormais plus actif.
                            </p>

                            <p style="margin:0 0 24px 0; font-size:16px; line-height:1.7;">
                                Si vous êtes à l’origine de cette demande, aucune autre action n’est requise.
                                Si cette suppression n’a pas été effectuée par vous, nous vous invitons à nous contacter rapidement.
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:24px 0; background:#f9fafb; border:1px solid #e5e7eb; border-radius:14px;">
                                <tr>
                                    <td style="padding:20px;">
                                        <p style="margin:0 0 10px 0; font-size:15px; font-weight:700; color:#111827;">
                                            Besoin d’aide ?
                                        </p>
                                        <p style="margin:0; font-size:14px; line-height:1.7; color:#4b5563;">
                                            Vous pouvez nous écrire à tout moment si vous souhaitez signaler une action non autorisée ou obtenir des informations complémentaires.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 12px 0; font-size:15px; line-height:1.7; color:#6b7280;">
                                Cet email vous a été envoyé automatiquement par Kanbanio.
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