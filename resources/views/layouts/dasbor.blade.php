<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Dashboard')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
theme: { extend: {
fontFamily: { sans: ['Poppins', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
colors: { forest: '#3E5D3C', forestdark: '#2F4A2E', cream: '#F9ECCD', sand: '#E3D9BF', tan: '#D2A874', ink: '#232934' }
} }
}
</script>
</head>
<body class="bg-cream font-sans text-ink antialiased">

<x-sidebar-dashboard :menu="$menu" :brand-sub="$brandSub" />

<div class="md:pl-64">
<main class="px-5 py-8 lg:px-8">
@yield('content')
</main>
</div>
</body>
</html>