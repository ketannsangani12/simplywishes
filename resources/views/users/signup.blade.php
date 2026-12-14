@extends('layouts.app')

@section('title', 'Simply Wishes - Sign Up')

@push('head')
  <script src="/js/signup.js?v={{ @filemtime(public_path('js/signup.js')) }}" defer></script>
@endpush

@section('content')
<main class="flex-grow">
      <section class="py-12 sm:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl">
          <div class="mb-8">
            <h1 class="text-3xl font-display font-bold text-brand-blue-light dark:text-white">Sign Up</h1>
            <p class="mt-2 text-text-muted-light dark:text-text-muted-dark">Create your account to start wishing,
              donating, and sharing stories.</p>
          </div>
          <div class="bg-surface-light dark:bg-surface-dark rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-6 sm:p-8">
            <form class="space-y-6" method="post" action="{{ route('signup.submit') }}" id="signup-form" novalidate enctype="multipart/form-data" autocomplete="off">
              @csrf
              <div class="absolute -left-[9999px] top-auto h-px w-px overflow-hidden opacity-0 pointer-events-none" aria-hidden="true">
                <label for="signup-username-decoy">Username</label>
                <input id="signup-username-decoy" type="text" autocomplete="username" tabindex="-1" />
                <label for="signup-password-decoy">Password</label>
                <input id="signup-password-decoy" type="password" autocomplete="current-password" tabindex="-1" />
              </div>
              @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                  <p class="font-semibold">Please fix the following:</p>
                  <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif
              <div class="grid gap-6 md:grid-cols-2">
                <div class="md:col-span-2">
                  <label class="block text-sm font-semibold text-text-light dark:text-text-dark mb-2" for="email">Email
                    Address <span class="text-red-500">*</span></label>
                  <input id="email" name="email" required value="{{ old('email') }}"
                    class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-surface-dark text-text-light dark:text-text-dark px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary"
                    placeholder="you@example.com" type="email" autocomplete="off" autocapitalize="none" spellcheck="false" />
                  @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                  @enderror
                </div>
                <div>
                  <label class="block text-sm font-semibold text-text-light dark:text-text-dark mb-2" for="first-name">First
                    Name <span class="text-red-500">*</span></label>
                  <input id="first-name" name="first-name" required value="{{ old('first-name') }}"
                    class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-surface-dark text-text-light dark:text-text-dark px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary"
                    type="text" />
                  @error('first-name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                  @enderror
                </div>
                <div>
                  <label class="block text-sm font-semibold text-text-light dark:text-text-dark mb-2" for="last-name">Last
                    Name <span class="text-red-500">*</span></label>
                  <input id="last-name" name="last-name" required value="{{ old('last-name') }}"
                    class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-surface-dark text-text-light dark:text-text-dark px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary"
                    type="text" />
                  @error('last-name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                  @enderror
                </div>
                <div class="md:col-span-2">
                  <label class="block text-sm font-semibold text-text-light dark:text-text-dark mb-2" for="about">About me</label>
                  <textarea id="about" name="about" rows="3"
                    class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-surface-dark text-text-light dark:text-text-dark px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary"
                    placeholder="Tell us a bit about yourself">{{ old('about') }}</textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:col-span-2">
                  <div>
                    <label class="block text-sm font-semibold text-text-light dark:text-text-dark mb-2" for="country">Country
                      <span class="text-red-500">*</span></label>
                    <select id="country" name="country" required data-states-url="{{ route('states.by.country', ['country' => '__ID__']) }}"
                      class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-surface-dark text-text-light dark:text-text-dark px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary">
                      <option value="">--Select Country--</option>
                      @foreach ($countries as $country)
                        <option value="{{ $country->id }}" @selected(old('country') == $country->id)>{{ $country->name }}</option>
                      @endforeach
                    </select>
                    @error('country')
                      <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                  </div>
                  <div>
                    <label class="block text-sm font-semibold text-text-light dark:text-text-dark mb-2" for="state">State
                      <span class="text-red-500">*</span></label>
                    <select id="state" name="state" required @if($states->isEmpty()) disabled @endif data-cities-url="{{ route('cities.by.state', ['state' => '__ID__']) }}"
                      class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-surface-dark text-text-light dark:text-text-dark px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary">
                      <option value="">--Select State--</option>
                      @foreach ($states as $state)
                        <option value="{{ $state->id }}" @selected(old('state') == $state->id)>{{ $state->name }}</option>
                      @endforeach
                    </select>
                    @error('state')
                      <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                  </div>
                  <div>
                    <label class="block text-sm font-semibold text-text-light dark:text-text-dark mb-2" for="city">City
                      <span class="text-red-500">*</span></label>
                    <select id="city" name="city" required @if($cities->isEmpty()) disabled @endif
                      class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-surface-dark text-text-light dark:text-text-dark px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary">
                      <option value="">--Select City--</option>
                      @foreach ($cities as $city)
                        <option value="{{ $city->id }}" @selected(old('city') == $city->id)>{{ $city->name }}</option>
                      @endforeach
                    </select>
                    @error('city')
                      <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                  </div>
                </div>
                <div>
                  <label class="block text-sm font-semibold text-text-light dark:text-text-dark mb-2" for="password">Password
                    <span class="text-red-500">*</span></label>
                  <div class="relative">
                    <input id="password" name="password" required
                      class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-surface-dark text-text-light dark:text-text-dark px-4 py-3 pr-12 focus:ring-2 focus:ring-primary focus:border-primary"
                      type="password" autocomplete="new-password" />
                    <button type="button" aria-label="Show password"
                      class="absolute inset-y-0 right-3 flex items-center text-text-muted-light dark:text-text-muted-dark hover:text-primary"
                      data-toggle-password="password">
                      <span class="material-symbols-outlined text-xl" aria-hidden="true" data-icon>visibility</span>
                    </button>
                  </div>
                  @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                  @enderror
                </div>
                <div>
                  <label class="block text-sm font-semibold text-text-light dark:text-text-dark mb-2" for="confirm">Verify
                    Password <span class="text-red-500">*</span></label>
                  <div class="relative">
                    <input id="confirm" name="confirm" required
                      class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-surface-dark text-text-light dark:text-text-dark px-4 py-3 pr-12 focus:ring-2 focus:ring-primary focus:border-primary"
                      type="password" autocomplete="new-password" />
                    <button type="button" aria-label="Show password"
                      class="absolute inset-y-0 right-3 flex items-center text-text-muted-light dark:text-text-muted-dark hover:text-primary"
                      data-toggle-password="confirm">
                      <span class="material-symbols-outlined text-xl" aria-hidden="true" data-icon>visibility</span>
                    </button>
                  </div>
                  @error('confirm')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                  @enderror
                </div>
              </div>

              <div class="space-y-3">
                <p class="text-sm font-semibold text-text-light dark:text-text-dark">Profile Image</p>
                <label
                  class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-brand-blue-light text-white dark:bg-brand-blue-dark cursor-pointer hover:opacity-90">
                  <span class="material-icons text-base">cloud_upload</span>
                  <span>Choose an image from your files</span>
                  <input class="hidden" type="file" name="avatar" accept="image/*" />
                </label>
                <p class="text-sm text-text-muted-light dark:text-text-muted-dark">Upload a JPG, PNG, WEBP, or GIF image up to 10 MB.</p>
                @error('avatar')
                  <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="text-sm text-text-muted-light dark:text-text-muted-dark">Or, choose one of the default images
                  below</p>
                <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-3">
                  @php
                    $defaultImages = [];
                    $candidateDirectories = [
                      public_path('images/users-default'),
                      base_path('../public_html/images/users-default'),
                    ];

                    foreach ($candidateDirectories as $directory) {
                      if (!is_dir($directory)) {
                        continue;
                      }

                      $defaultImages = glob($directory . '/*') ?: [];

                      if ($defaultImages !== []) {
                        sort($defaultImages);
                        break;
                      }
                    }
                  @endphp
                  @foreach ($defaultImages as $index => $path)
                    @php
                      $fileName = basename($path);
                    @endphp
                    <label class="relative group cursor-pointer">
                      <input class="peer sr-only" name="avatar-default" type="radio" value="{{ $fileName }}"
                        @checked(old('avatar-default', $index === 0 ? $fileName : null) === $fileName) />
                      <img alt="Avatar option {{ $index + 1 }}"
                        class="w-16 h-16 rounded-lg border border-gray-200 bg-white object-cover"
                        src="{{ asset('images/users-default/' . $fileName) }}" />
                      <span
                        class="absolute inset-0 rounded-lg ring-2 ring-primary/70 opacity-0 peer-checked:opacity-100 transition-opacity"></span>
                    </label>
                  @endforeach
                </div>
              </div>

              <div>
                <div class="flex items-start gap-3">
                  <input class="mt-1 h-4 w-4 text-primary border-gray-300 rounded focus:ring-primary" id="terms" name="terms" type="checkbox" required />
                  <label class="text-sm text-text-light dark:text-text-dark" for="terms">I agree to the <a class="text-brand-blue-light hover:underline" href="{{ route('terms.of.use') }}">Terms Of Use</a>, <a class="text-brand-blue-light hover:underline" href="{{ route('community.guidelines') }}">Community Guidelines</a> and <a class="text-brand-blue-light hover:underline" href="{{ route('privacy.policy') }}">Privacy Policy</a> <span class="text-red-500">*</span></label>
                </div>
                <p class="mt-1 text-sm text-red-600 hidden" id="terms-error">Please acknowledge you accept this condition.</p>
              </div>

              <div class="pt-2">
                <button
                  class="px-6 py-3 rounded-lg bg-primary text-brand-blue-light font-semibold hover:bg-primary/90 transition-colors shadow-sm"
                  type="submit">Sign Up</button>
              </div>
            </form>
          </div>
        </div>
      </section>
    </main>
@endsection
