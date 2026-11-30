import nodemailer from 'nodemailer';

export default async function handler(req, res) {
    if (req.method !== 'POST') {
        return res.status(405).json({ success: false, error: 'Method not allowed' });
    }

    const { to_email, to_name, subject, message } = req.body;

    if (!to_email || !subject || !message) {
        return res.status(400).json({ success: false, error: 'Missing required fields.' });
    }

    const transporter = nodemailer.createTransport({
        host: 'smtp.gmail.com',
        port: 587,
        secure: false,
        auth: {
            user: process.env.MAIL_USER, // set in Vercel environment variables
            pass: process.env.MAIL_PASS, // set in Vercel environment variables
        },
    });

    const htmlMessage = message.replace(/\n/g, '<br>');

    try {
        await transporter.sendMail({
            from: `"Master Muscle Gym" <${process.env.MAIL_USER}>`,
            to: `"${to_name}" <${to_email}>`,
            subject,
            text: message,
            html: `
                <div style="font-family:sans-serif;font-size:15px;color:#1f2328;max-width:600px;margin:0 auto">
                    <div style="background:#111;padding:20px 24px;border-radius:8px 8px 0 0">
                        <span style="color:#fff;font-weight:900;font-size:18px;letter-spacing:1px;text-transform:uppercase">Master Muscle</span>
                    </div>
                    <div style="padding:24px;border:1px solid #e5e7eb;border-top:none;border-radius:0 0 8px 8px">
                        <p style="margin:0 0 16px">Hi <strong>${to_name}</strong>,</p>
                        <div style="line-height:1.7">${htmlMessage}</div>
                    </div>
                </div>`,
        });

        return res.status(200).json({ success: true });
    } catch (err) {
        console.error('Mail error:', err);
        return res.status(500).json({ success: false, error: err.message });
    }
}
