import nodemailer from "nodemailer";

export default async function handler(req, res) {
  const { email } = req.body;

  const otp = Math.floor(1000 + Math.random() * 9000);

  let transporter = nodemailer.createTransport({
    service: "gmail",
    auth: {
      user: "creatorbalakumar@gmail.com",
      pass: "bgzyenwlewjmfsse",
    },
  });

  try {
    await transporter.sendMail({
      from: "creatorbalakumar@gmail.com",
      to: email,
      subject: "Your OTP",
      html: `<h1>${otp}</h1>`,
    });

    res.status(200).json({
      status: "success",
      otp: otp, // ⚠️ remove in production
    });

  } catch (error) {
    res.status(500).json({
      status: "error",
      message: error.toString(),
    });
  }
}