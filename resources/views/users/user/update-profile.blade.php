@extends('layouts.app', ['bodyClass' => 'bg-background-light text-text-light font-sans antialiased', 'headerPartial' => 'partials.header-auth'])

@section('title', 'Simply Wishes - Update Profile')

@push('head')
  <script src="/js/update-profile.js?v={{ @filemtime(public_path('js/update-profile.js')) }}" defer></script>
@endpush

@section('content')
@php
  $profileImage = $user?->profile_image
    ? (filter_var($user->profile_image, FILTER_VALIDATE_URL) ? $user->profile_image : asset($user->profile_image))
    : null;
  $hasProfileImage = filled($profileImage);
  $currentFullName = trim(($user?->first_name ?? '') . ' ' . ($user?->last_name ?? '')) ?: ($user?->name ?? 'Your profile');
  $defaultImages = [];
  $candidateDirectories = [
    public_path('images/users-default'),
    base_path('../public_html/images/users-default'),
  ];

  foreach ($candidateDirectories as $directory) {
    if (! is_dir($directory)) {
      continue;
    }

    $defaultImages = glob($directory . '/*') ?: [];
    if ($defaultImages !== []) {
      sort($defaultImages);
      break;
    }
  }
@endphp

<main class="flex-1">
  <section class="relative overflow-hidden py-10 sm:py-14">
    <div class="absolute inset-0 bg-gradient-to-br from-[#e0f2fe] via-white to-[#fef9c3] opacity-70"></div>
    <div class="container relative mx-auto px-4 sm:px-6 lg:px-8">
      <div class="max-w-6xl mx-auto bg-white rounded-2xl border border-gray-200 shadow-glow">
        <div class="p-6 sm:p-8 border-b border-gray-100">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
              <p class="text-sm font-semibold text-text-muted-light uppercase tracking-wide">Account settings</p>
              <h1 class="text-3xl font-display font-bold text-brand-blue-light">Update profile</h1>
            </div>
            <div class="text-sm text-text-muted-light">
              Logged in as <span class="font-semibold text-text-light">{{ $currentFullName }}</span>
            </div>
          </div>
        </div>

        <form class="p-6 sm:p-8 space-y-8" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="profile-form">
          @csrf
          @method('PUT')

          @if (session('status'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
              {{ session('status') }}
            </div>
          @endif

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
            <div class="space-y-2">
              <label class="text-sm font-semibold text-text-light" for="account-email">Email <span class="text-red-500">*</span></label>
              <input id="account-email" name="email" type="email" value="{{ old('email', $user?->email) }}"
                class="w-full rounded-lg border border-gray-200 bg-white text-text-light px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary" />
              @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div class="space-y-2">
                <label class="text-sm font-semibold text-text-light" for="first-name">First name <span class="text-red-500">*</span></label>
                <input id="first-name" name="first-name" type="text" value="{{ old('first-name', $user?->first_name) }}"
                  class="w-full rounded-lg border border-gray-200 bg-white text-text-light px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary" />
                @error('first-name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
              </div>
              <div class="space-y-2">
                <label class="text-sm font-semibold text-text-light" for="last-name">Last name <span class="text-red-500">*</span></label>
                <input id="last-name" name="last-name" type="text" value="{{ old('last-name', $user?->last_name) }}"
                  class="w-full rounded-lg border border-gray-200 bg-white text-text-light px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary" />
                @error('last-name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
              </div>
            </div>

            <div class="md:col-span-2 space-y-2">
              <label class="text-sm font-semibold text-text-light" for="about">About me</label>
              <textarea id="about" name="about" rows="4"
                class="w-full rounded-lg border border-gray-200 bg-white text-text-light px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary"
                placeholder="Tell the community a little about yourself">{{ old('about', $user?->about) }}</textarea>
              @error('about')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 md:col-span-2">
              <div class="space-y-2">
                <label class="text-sm font-semibold text-text-light" for="country">Country <span class="text-red-500">*</span></label>
                <select id="country" name="country"
                  data-states-url="{{ route('states.by.country', ['country' => '__ID__']) }}"
                  class="w-full rounded-lg border border-gray-200 bg-white text-text-light px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary">
                  <option value="">--Select Country--</option>
                  @foreach ($countries as $country)
                    <option value="{{ $country->id }}" @selected((string) old('country', $selectedCountry?->id) === (string) $country->id)>{{ $country->name }}</option>
                  @endforeach
                </select>
                @error('country')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
              </div>

              <div class="space-y-2">
                <label class="text-sm font-semibold text-text-light" for="state">State <span class="text-red-500">*</span></label>
                <select id="state" name="state" disabled data-selected-id="{{ old('state', $selectedState?->id ?? '') }}" data-cities-url="{{ route('cities.by.state', ['state' => '__ID__']) }}"
                  class="w-full rounded-lg border border-gray-200 bg-white text-text-light px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary">
                  <option value="">--Select State--</option>
                </select>
                @error('state')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
              </div>

              <div class="space-y-2">
                <label class="text-sm font-semibold text-text-light" for="city">City <span class="text-red-500">*</span></label>
                <select id="city" name="city" disabled data-selected-id="{{ old('city', $selectedCity?->id ?? '') }}"
                  class="w-full rounded-lg border border-gray-200 bg-white text-text-light px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary">
                  <option value="">--Select City--</option>
                </select>
                @error('city')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
              </div>
            </div>
          </div>

          <div class="grid lg:grid-cols-[280px_1fr] gap-6">
            <div class="space-y-4">
              <div class="space-y-2">
                <p class="text-sm font-semibold text-text-light">Profile image</p>
                <div class="relative flex w-52 h-52 items-center justify-center rounded-2xl overflow-hidden border-2 border-primary/50 bg-gray-50 shadow-sm">
                  <img
                    id="profile-preview"
                    class="w-full h-full object-cover {{ $hasProfileImage ? '' : 'hidden' }}"
                    alt="Current profile"
                    src="{{ $profileImage ?? '' }}"
                  />
                  <div
                    id="profile-placeholder"
                    class="flex h-full w-full items-center justify-center bg-slate-100 text-slate-400 {{ $hasProfileImage ? 'hidden' : '' }}"
                    aria-hidden="true"
                  >
                    <span class="material-symbols-outlined text-[6rem]">account_circle</span>
                  </div>
                </div>
                <div class="flex flex-wrap gap-3">
                  <label class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-brand-blue-light text-white text-sm font-semibold hover:opacity-90 transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-base">cloud_upload</span>
                    Upload new
                    <input class="hidden" type="file" name="avatar" accept="image/*" id="avatar-input" />
                  </label>
                  <label class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-red-200 text-sm font-semibold text-red-600 hover:bg-red-50 transition-colors cursor-pointer">
                    <input type="checkbox" name="remove_avatar" value="1" class="hidden" id="remove-avatar">
                    <span class="material-symbols-outlined text-base">delete</span>
                    Remove
                  </label>
                </div>
                @error('avatar')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
              </div>

              <p class="text-sm text-text-muted-light">Upload a square image for the best result.</p>
            </div>

            <div class="space-y-3">
              <p class="text-sm font-semibold text-text-light">Or, choose one from the default images</p>
              <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-3">
                @foreach ($defaultImages as $index => $path)
                  @php $fileName = basename($path); @endphp
                  <label class="relative group cursor-pointer">
                    <input class="peer sr-only" name="avatar-default" type="radio" value="{{ $fileName }}" @checked(($user?->profile_image === 'images/users-default/' . $fileName)) />
                    <img alt="Avatar option {{ $index + 1 }}" class="w-14 h-14 rounded-full border-2 border-gray-200 bg-white object-cover"
                      src="{{ asset('images/users-default/' . $fileName) }}" />
                    <span class="absolute inset-0 rounded-full ring-2 ring-primary/70 opacity-0 peer-checked:opacity-100 transition-opacity"></span>
                  </label>
                @endforeach
              </div>
            </div>
          </div>

          <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-200 text-sm font-semibold text-brand-blue-light hover:border-primary hover:text-primary transition-colors">
              <span class="material-symbols-outlined text-base">undo</span>
              Reset
            </a>
            <button class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-brand-blue-light text-white text-sm font-semibold hover:opacity-90 transition-colors">
              <span class="material-symbols-outlined text-base">save</span>
              Save changes
            </button>
          </div>
        </form>

        <form class="px-6 pb-8 sm:px-8" method="POST" action="{{ route('profile.password.update') }}" id="password-form">
          @csrf
          @method('PUT')

          <div class="rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-sm">
            <div class="mb-4">
              <h2 class="text-lg font-semibold text-brand-blue-light">Change Password</h2>
              <p class="text-sm text-text-muted-light">Set a new password for your account.</p>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
              <div class="space-y-2">
                <label class="text-sm font-semibold text-text-light" for="password">New password</label>
                <input id="password" name="password" type="password" placeholder="Enter new password"
                  class="w-full rounded-lg border border-gray-200 bg-white text-text-light px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary" />
                @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
              </div>
              <div class="space-y-2">
                <label class="text-sm font-semibold text-text-light" for="confirm">Confirm password</label>
                <input id="confirm" name="confirm" type="password" placeholder="Re-enter password"
                  class="w-full rounded-lg border border-gray-200 bg-white text-text-light px-4 py-3 focus:ring-2 focus:ring-primary focus:border-primary" />
                @error('confirm')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
              </div>
            </div>
            <div class="mt-4 flex justify-end">
              <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-brand-blue-light text-white text-sm font-semibold hover:opacity-90 transition-colors">
                <span class="material-symbols-outlined text-base">lock_reset</span>
                Update password
              </button>
            </div>
          </div>
        </form>

        <div class="px-6 pb-8 sm:px-8">
          <div class="rounded-2xl border border-red-200 bg-red-50/60 p-5 sm:p-6">
            <div class="mb-4">
              <h2 class="text-lg font-semibold text-red-700">Delete account</h2>
              <p class="text-sm text-red-700/80">
                This permanently deactivates your account and removes your personal information. You'll be logged out and won't be able to sign back in. Your existing wishes, donations, and posts will stay visible to others but will be shown from "Deleted User".
              </p>
            </div>
            <button type="button" id="open-delete-account" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-red-300 bg-white text-sm font-semibold text-red-700 hover:bg-red-100 transition-colors">
              <span class="material-symbols-outlined text-base">person_remove</span>
              Delete my account
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<div id="delete-account-modal" @if (session('open_delete_account') || $errors->getBag('deleteAccount')->has('delete_password')) data-open-on-load @endif class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="delete-account-title">
  <div class="w-full max-w-md rounded-2xl bg-white shadow-xl border border-gray-200">
    <form method="POST" action="{{ route('profile.destroy') }}" class="p-6 space-y-4">
      @csrf
      @method('DELETE')

      <div class="flex items-start gap-3">
        <span class="material-symbols-outlined text-red-600 text-3xl">warning</span>
        <div>
          <h2 id="delete-account-title" class="text-lg font-semibold text-text-light">Delete your account?</h2>
          <p class="mt-1 text-sm text-text-muted-light">This can't be undone. Enter your password to confirm.</p>
        </div>
      </div>

      <div class="space-y-2">
        <label class="text-sm font-semibold text-text-light" for="delete-password">Password</label>
        <input id="delete-password" name="delete_password" type="password" autocomplete="current-password"
          class="w-full rounded-lg border border-gray-200 bg-white text-text-light px-4 py-3 focus:ring-2 focus:ring-red-300 focus:border-red-400" />
        @error('delete_password', 'deleteAccount')<p id="delete-password-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
      </div>

      <div class="flex justify-end gap-3 pt-2">
        <button type="button" id="cancel-delete-account" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-200 text-sm font-semibold text-text-light hover:border-gray-300 transition-colors">
          Cancel
        </button>
        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-semibold hover:bg-red-700 transition-colors">
          <span class="material-symbols-outlined text-base">delete_forever</span>
          Permanently delete
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
