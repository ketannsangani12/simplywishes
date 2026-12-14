<!DOCTYPE html>
<html class="scroll-smooth" lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <link rel="icon" type="image/png" href="{{ asset('images/simplywishes-icon.png') }}" />
  <title>@yield('title', 'Simply Wishes - Admin')</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap"
    rel="stylesheet" />
  <script src="/js/tailwind-config.js?v={{ @filemtime(public_path('js/tailwind-config.js')) }}"></script>
  <script src="/js/admin-forms.js?v={{ @filemtime(public_path('js/admin-forms.js')) }}" defer></script>
  @stack('head')
</head>

<body class="bg-background-light dark:bg-background-dark text-text-light dark:text-text-dark font-sans antialiased">
  <div class="flex flex-col min-h-screen">
    <header class="sticky top-0 z-50 bg-surface-light/80 dark:bg-surface-dark/80 backdrop-blur-sm shadow-sm">
      <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4 h-16">
          <a aria-label="Admin dashboard" class="flex items-center gap-3" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/simplywishes-logo.png') }}" alt="Simply Wishes" class="w-24 h-auto shrink-0" />
            <span class="text-xs font-semibold uppercase tracking-[0.2em] text-text-muted-light dark:text-text-muted-dark border-l border-border-light dark:border-border-dark pl-3">Admin</span>
          </a>
          <div class="flex items-center gap-5">
            <a class="text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'text-[#1f70c1] dark:text-brand-blue-dark' : 'text-text-light dark:text-text-dark' }} hover:text-[#1f70c1] transition-colors" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="text-sm font-medium {{ request()->routeIs('admin.happy-stories.*') ? 'text-[#1f70c1] dark:text-brand-blue-dark' : 'text-text-light dark:text-text-dark' }} hover:text-[#1f70c1] transition-colors" href="{{ route('admin.happy-stories.index') }}">Happy Stories</a>
            <a class="text-sm font-medium {{ request()->routeIs('admin.reports.*') ? 'text-[#1f70c1] dark:text-brand-blue-dark' : 'text-text-light dark:text-text-dark' }} hover:text-[#1f70c1] transition-colors" href="{{ route('admin.reports.index') }}">Reports</a>
            <a class="text-sm font-medium {{ request()->routeIs('admin.password.*') ? 'text-[#1f70c1] dark:text-brand-blue-dark' : 'text-text-light dark:text-text-dark' }} hover:text-[#1f70c1] transition-colors" href="{{ route('admin.password.edit') }}">Change Password</a>
            <span class="hidden sm:block text-sm text-text-muted-light dark:text-text-muted-dark border-l border-border-light dark:border-border-dark pl-5">{{ auth()->user()->name }}</span>
            <form method="post" action="{{ route('admin.logout') }}">
              @csrf
              <button class="px-4 py-2 bg-[#1f70c1] text-white text-sm font-semibold rounded-md hover:bg-[#185da0] transition-colors" type="submit">Log Out</button>
            </form>
          </div>
        </div>
      </nav>
    </header>

    <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-10">
      @if (session('status'))
        <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-3 py-2 text-sm text-green-700">
          {{ session('status') }}
        </div>
      @endif
      @yield('content')
    </main>
  </div>
</body>

</html>
