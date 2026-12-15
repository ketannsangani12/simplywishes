<header class="sticky top-0 z-50 bg-surface-light/80 dark:bg-surface-dark/80 backdrop-blur-sm shadow-sm">
      <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-x-3 gap-y-2 py-4 md:flex-wrap xl:flex-nowrap xl:py-0 xl:h-20">
          <a aria-label="Simply Wishes homepage" class="flex items-center gap-3 shrink-0" href="{{ route('home') }}">
            <img src="{{ asset('images/simplywishes-logo.png') }}" alt="Simply Wishes" class="w-32 sm:w-36 h-auto shrink-0" />
          </a>
          <div class="order-last hidden basis-full items-center justify-center gap-x-4 md:flex xl:order-none xl:basis-auto 2xl:gap-x-7">
            <a class="text-sm 2xl:text-base font-medium whitespace-nowrap text-text-light dark:text-text-dark hover:text-primary transition-colors"
              href="{{ route('home') }}">Home</a>
            <a class="text-sm 2xl:text-base font-medium whitespace-nowrap text-text-light dark:text-text-dark hover:text-primary transition-colors"
              href="{{ route('wishes.create') }}">Make a Wish</a>
            <a class="text-sm 2xl:text-base font-medium whitespace-nowrap text-text-light dark:text-text-dark hover:text-primary transition-colors"
              href="{{ route('donations.create') }}">Donate an item</a>
            <a class="text-sm 2xl:text-base font-medium whitespace-nowrap text-text-light dark:text-text-dark hover:text-primary transition-colors"
              href="{{ route('wishes.active') }}">Active Wishes & Donations</a>
            <a class="text-sm 2xl:text-base font-medium whitespace-nowrap text-text-light dark:text-text-dark hover:text-primary transition-colors"
              href="{{ route('about') }}">About Us</a>
          </div>
          <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('signup') }}"
              class="hidden sm:inline-block px-4 py-2 2xl:px-5 2xl:py-2.5 text-sm font-semibold whitespace-nowrap bg-primary/20 text-brand-blue-light dark:text-primary rounded-lg hover:bg-primary/30 transition-colors">Signup</a>
            <a href="{{ route('login') }}"
              class="hidden sm:inline-block px-4 py-2 2xl:px-5 2xl:py-2.5 text-sm font-semibold whitespace-nowrap bg-brand-blue-light text-white dark:bg-brand-blue-dark dark:text-brand-blue-light rounded-lg hover:opacity-90 transition-opacity">Log
              In</a>
            <details class="relative hidden md:block">
              <summary aria-label="More menu"
                class="list-none p-2 rounded-md text-text-light dark:text-text-dark hover:bg-gray-100 dark:hover:bg-gray-800 cursor-pointer">
                <span class="material-symbols-outlined">menu</span>
              </summary>
              <div
                class="absolute right-0 mt-2 w-64 rounded-lg shadow-lg bg-surface-light dark:bg-surface-dark border border-gray-200 dark:border-gray-700 py-2">
                <a class="block px-4 py-2 text-sm text-text-light dark:text-text-dark hover:bg-gray-100 dark:hover:bg-gray-800"
                  href="{{ route('happy.stories') }}">Happy Stories</a>
                <a class="block px-4 py-2 text-sm text-text-light dark:text-text-dark hover:bg-gray-100 dark:hover:bg-gray-800"
                  href="{{ route('wishers.granters.donors') }}">Wishers, Granters &amp; Donors</a>
              </div>
            </details>
            <details class="relative shrink-0 md:hidden">
              <summary class="list-none px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-700 text-sm font-semibold text-text-light dark:text-text-dark hover:bg-gray-100 dark:hover:bg-gray-800 cursor-pointer">
                Menu
              </summary>
              <div
                class="absolute right-0 mt-2 w-56 max-w-[calc(100vw-2rem)] max-h-[calc(100dvh-5rem)] overflow-y-auto rounded-lg shadow-lg bg-surface-light dark:bg-surface-dark border border-gray-200 dark:border-gray-700 py-2">
                <a class="block px-4 py-2 text-sm text-text-light dark:text-text-dark hover:bg-gray-100 dark:hover:bg-gray-800"
                  href="{{ route('home') }}">Home</a>
                <a class="block px-4 py-2 text-sm text-text-light dark:text-text-dark hover:bg-gray-100 dark:hover:bg-gray-800"
                  href="{{ route('wishes.create') }}">Make a Wish</a>
                <a class="block px-4 py-2 text-sm text-text-light dark:text-text-dark hover:bg-gray-100 dark:hover:bg-gray-800"
                  href="{{ route('donations.create') }}">Donate an item</a>
                <a class="block px-4 py-2 text-sm text-text-light dark:text-text-dark hover:bg-gray-100 dark:hover:bg-gray-800"
                  href="{{ route('wishes.active') }}">Active Wishes &amp; Donations</a>
                <a class="block px-4 py-2 text-sm text-text-light dark:text-text-dark hover:bg-gray-100 dark:hover:bg-gray-800"
                  href="{{ route('happy.stories') }}">Happy Stories</a>
                <a class="block px-4 py-2 text-sm text-text-light dark:text-text-dark hover:bg-gray-100 dark:hover:bg-gray-800"
                  href="{{ route('wishers.granters.donors') }}">Wishers, Granters &amp; Donors</a>
                <a class="block px-4 py-2 text-sm text-text-light dark:text-text-dark hover:bg-gray-100 dark:hover:bg-gray-800"
                  href="{{ route('about') }}">About Us</a>
                <div class="sm:hidden border-t border-gray-200 dark:border-gray-700 mt-2 pt-2">
                  <a class="block px-4 py-2 text-sm text-text-light dark:text-text-dark hover:bg-gray-100 dark:hover:bg-gray-800"
                    href="{{ route('signup') }}">Signup</a>
                  <a class="block px-4 py-2 text-sm text-text-light dark:text-text-dark hover:bg-gray-100 dark:hover:bg-gray-800"
                    href="{{ route('login') }}">Log In</a>
                </div>
              </div>
            </details>
          </div>
        </div>
      </nav>
    </header>
