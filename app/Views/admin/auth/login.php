<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-100 p-4">
    <form action="/admin/login" method="post" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-sm">
        <?= csrf_field() ?>
        <h1 class="text-2xl font-bold">Admin Login</h1>
        <p class="mt-1 text-sm text-slate-600">Masuk untuk mengelola website Yayasan Fajar.</p>
        <?php if (session('error')): ?><div class="mt-3 rounded bg-red-100 p-2 text-sm text-red-700"><?= esc(session('error')) ?></div><?php endif; ?>
        <?php if (session('errors')): ?>
            <div class="mt-3 rounded bg-red-100 p-2 text-sm text-red-700"><?php foreach ((array) session('errors') as $error): ?><p><?= esc($error) ?></p><?php endforeach; ?></div>
        <?php endif; ?>
        <div class="mt-4 space-y-3">
            <input type="email" name="email" placeholder="Email" value="<?= old('email') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input type="password" name="password" placeholder="Password" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
        </div>
        <button type="submit" class="mt-4 w-full rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Login</button>
    </form>
</body>
</html>
