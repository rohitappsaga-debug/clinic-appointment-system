<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accept Invitation — Clinic Portal</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f5f5f7; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .card { background: white; border-radius: 28px; padding: 48px; width: 100%; max-width: 440px; box-shadow: 0 8px 60px rgba(0,0,0,0.08); }
        .logo { width: 56px; height: 56px; background: linear-gradient(135deg, #6320ee, #7c3aed); border-radius: 18px; display: flex; align-items: center; justify-content: center; margin-bottom: 28px; }
        .logo svg { width: 28px; height: 28px; fill: white; }
        h1 { font-size: 26px; font-weight: 800; color: #1a1a2e; margin-bottom: 6px; }
        p { color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 28px; }
        label { display: block; font-size: 11px; font-weight: 800; color: #888; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 6px; }
        input { width: 100%; padding: 14px 16px; border: 2px solid #e8e8f0; border-radius: 14px; font-size: 14px; font-weight: 500; outline: none; transition: all 0.2s; margin-bottom: 16px; }
        input:focus { border-color: #6320ee; box-shadow: 0 0 0 4px rgba(99,32,238,0.1); }
        .badge { display: inline-block; background: #f0ebff; color: #6320ee; border-radius: 10px; padding: 4px 12px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; }
        button { width: 100%; padding: 16px; background: linear-gradient(135deg, #6320ee, #7c3aed); color: white; border: none; border-radius: 16px; font-size: 15px; font-weight: 800; cursor: pointer; margin-top: 8px; transition: transform 0.2s; letter-spacing: 0.5px; }
        button:hover { transform: scale(1.02); }
        .error { color: #ef4444; font-size: 12px; font-weight: 600; margin-top: -12px; margin-bottom: 12px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        </div>
        <span class="badge">{{ str_replace('_', ' ', $user->role) }}</span>
        <h1>Welcome aboard!</h1>
        <p>You've been invited to join <strong>Clinic Portal</strong>. Set up your account below to get started.</p>

        <form method="POST" action="{{ route('invite.accept.submit', $token) }}">
            @csrf
            @if($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif
            <label>Your Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" placeholder="Full Name" required>

            <label>Email</label>
            <input type="email" value="{{ $user->email }}" disabled style="background:#f9f9f9; color:#888">

            <label>Create Password</label>
            <input type="password" name="password" placeholder="Minimum 8 characters" required>

            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" placeholder="Re-enter password" required>

            <button type="submit">Activate My Account →</button>
        </form>
    </div>
</body>
</html>
