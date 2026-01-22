<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }
        .success-container {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 8px 32px rgba(67,233,123,0.15);
            padding: 48px 32px;
            text-align: center;
            max-width: 400px;
        }
        .success-icon {
            font-size: 64px;
            color: #43e97b;
            margin-bottom: 24px;
            animation: pop 0.7s cubic-bezier(.68,-0.55,.27,1.55);
        }
        @keyframes pop {
            0% { transform: scale(0.5); opacity: 0; }
            80% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(1); }
        }
        .success-title {
            font-size: 2rem;
            font-weight: 600;
            color: #222;
            margin-bottom: 12px;
        }
        .success-msg {
            color: #555;
            font-size: 1.1rem;
            margin-bottom: 28px;
        }
        .btn-home {
            background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%);
            color: #fff;
            border: none;
            border-radius: 30px;
            padding: 12px 32px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.3s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(67,233,123,0.12);
            display: inline-block;
        }
        .btn-home:hover {
            background: linear-gradient(90deg, #11998e 0%, #38ef7d 100%);
            color: #fff;
            box-shadow: 0 8px 24px rgba(67,233,123,0.25);
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="success-title">Pembayaran Berhasil!</div>
        <div class="success-msg">Pembayaran berhasil dikonfirmasi.<br>Silakan cek email Anda untuk tiket digital dan instruksi masuk.</div>
        <a href="/" class="btn-home"><i class="fa fa-home mr-2"></i>Kembali ke Beranda</a>
    </div>
</body>
</html>