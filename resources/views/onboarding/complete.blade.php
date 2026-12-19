<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css'])

    <title>completed</title>
</head>

<body>
    <main class="w-full max-w-md mx-auto px-4">
        <img src="{{ asset('images/compleat.png') }}">
        <h1 class="mt-6 w-full text-center text-2xl font-bold">登録が完了しました</h1>
        <p class="mt-4 w-full text-center text-gray-500">家族の登録が完了しました。<br>早速献立を考えてみましょう！</p>
        <flux:button variant="primary" color="green" class="w-full my-4 " href="{{ route('dashboard') }}">
            トップページへ
        </flux:button>
    </main>
</body>

</html>
