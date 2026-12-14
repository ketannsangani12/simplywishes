@extends('layouts.app', ['bodyClass' => 'bg-background-light text-text-light font-sans antialiased', 'headerPartial' => 'partials.header-auth'])

@section('title', 'Simply Wishes - Inbox')

@push('head')
  <script src="/js/inbox.js?v={{ @filemtime(public_path('js/inbox.js')) }}" defer></script>
@endpush

@section('content')
<main class="flex-grow">
  <section class="relative overflow-hidden py-12 md:py-16 bg-gradient-to-br from-surface-light via-background-light to-surface-light">
    <div class="absolute inset-0 pointer-events-none">
      <div class="absolute top-10 left-24 w-32 h-32 bg-primary/25 rounded-full blur-3xl"></div>
      <div class="absolute bottom-10 right-24 w-40 h-40 bg-brand-blue-dark/10 rounded-full blur-3xl"></div>
    </div>
    <div class="container relative mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
        <div>
          <p class="text-sm uppercase tracking-[0.2em] text-primary font-semibold">Inbox</p>
          <h1 class="text-3xl md:text-4xl font-display font-bold text-brand-blue-light mt-2">Message center</h1>
        </div>
        <div class="flex items-center gap-3">
          <button id="open-new-message" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-brand-blue-light text-white text-sm font-semibold shadow hover:shadow-md">
            <span class="material-symbols-outlined text-base">add</span>
            New Message
          </button>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-[320px_minmax(0,1.3fr)_320px] gap-6">
        <!-- Conversation list -->
        <div class="bg-surface-light rounded-2xl shadow-lg border border-gray-200 flex flex-col">
          <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
            <div>
              <p class="text-lg font-semibold text-brand-blue-light">Messaging</p>
              <p class="text-sm text-text-muted-light"><span id="conversation-count">0</span> conversations</p>
            </div>
            <div class="flex items-center gap-2 text-text-muted-light">
              <button id="new-message-inline" class="p-2 rounded-md hover:bg-gray-100" aria-label="New message">
                <span class="material-symbols-outlined">edit_square</span>
              </button>
            </div>
          </div>
          <div class="px-4 pt-4 pb-2">
            <div class="flex items-center gap-2 px-4 py-3 rounded-xl bg-gray-100 text-text-muted-light">
              <span class="material-symbols-outlined text-base">search</span>
              <input id="conversation-search" aria-label="Search conversations" class="w-full bg-transparent border-0 p-0 text-sm focus:ring-0 placeholder:text-text-muted-light" placeholder="Search conversations" type="search" />
            </div>
          </div>
          <div id="conversation-list" class="divide-y divide-gray-100 max-h-[640px] overflow-y-auto"></div>
          <div id="conversation-empty" class="hidden px-6 py-12 text-center text-text-muted-light">
            <span class="material-symbols-outlined text-4xl text-gray-300">forum</span>
            <p class="mt-2 text-sm">No conversations yet.</p>
            <button id="empty-new-message" class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-brand-blue-light hover:underline">
              <span class="material-symbols-outlined text-base">add</span> Start a new message
            </button>
          </div>
        </div>

        <!-- Chat thread -->
        <div class="bg-surface-light rounded-2xl shadow-lg border border-gray-200 flex flex-col min-h-[560px]">
          <div id="chat-header" class="flex items-center justify-between px-6 py-4 border-b border-gray-200 hidden">
            <div>
              <div class="flex items-center gap-2">
                <span id="chat-status-dot" class="inline-flex h-2.5 w-2.5 rounded-full bg-gray-400"></span>
                <p class="text-lg font-semibold text-brand-blue-light" id="chat-name">&nbsp;</p>
              </div>
              <p class="text-xs text-text-muted-light mt-1" id="chat-status-label">Offline</p>
            </div>
            <div class="relative">
              <button id="chat-options-trigger" type="button" class="p-2 rounded-md hover:bg-gray-100 text-text-muted-light" aria-label="Conversation options">
                <span class="material-symbols-outlined">more_vert</span>
              </button>
              <div id="chat-options-menu" class="hidden absolute right-0 mt-1 w-56 bg-white border border-gray-200 rounded-xl shadow-lg py-2 text-left z-40">
                <button id="chat-delete-conversation" type="button" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2">
                  <span class="material-symbols-outlined text-base">delete</span> Delete conversation
                </button>
              </div>
            </div>
          </div>

          <div id="messages-container" class="flex-1 overflow-y-auto px-6 py-6 space-y-4 bg-gradient-to-b from-white to-gray-50"></div>

          <div id="chat-empty" class="flex-1 flex flex-col items-center justify-center text-center text-text-muted-light px-6">
            <span class="material-symbols-outlined text-5xl text-gray-300">chat</span>
            <p class="mt-3 text-sm">Select a conversation to start chatting.</p>
          </div>

          <div class="border-t border-gray-200 p-4">
            <div id="reply-preview" class="hidden items-start gap-3 mb-3 px-3 py-2 rounded-xl bg-gray-100 border-l-4 border-brand-blue-light">
              <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-brand-blue-light">Replying to <span id="reply-preview-name"></span></p>
                <p id="reply-preview-body" class="text-sm text-text-muted-light truncate"></p>
              </div>
              <button id="reply-cancel" type="button" class="p-1 rounded-md hover:bg-gray-200 text-text-muted-light" aria-label="Cancel reply">
                <span class="material-symbols-outlined text-base">close</span>
              </button>
            </div>
            <div class="flex items-end gap-3">
              <div class="relative">
                <button id="emoji-trigger" type="button" class="p-2 rounded-lg border border-gray-200 hover:bg-gray-100 text-text-muted-light disabled:opacity-40" aria-label="Add emoji">
                  <span class="material-symbols-outlined">mood</span>
                </button>
                <div id="emoji-menu" class="absolute bottom-full left-0 mb-2 w-60 bg-white border border-gray-200 rounded-xl shadow-lg p-3 hidden z-40">
                  <div class="flex items-center justify-between mb-2 px-1">
                    <p class="text-xs font-semibold text-text-muted-light">Emojis</p>
                  </div>
                  <div id="emoji-grid" class="grid grid-cols-6 gap-2 text-xl max-h-52 overflow-y-auto pr-1"></div>
                </div>
              </div>
              <div class="flex-1">
                <label class="sr-only" for="message-input">Write a message</label>
                <textarea class="w-full rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary focus:border-primary px-4 py-3 text-sm resize-none disabled:bg-gray-100"
                  id="message-input" placeholder="Write a message" rows="2" disabled></textarea>
              </div>
              <button id="send-button" type="button" class="inline-flex items-center justify-center px-4 py-3 bg-brand-blue-light text-white rounded-xl font-semibold shadow hover:shadow-md disabled:opacity-40"
                aria-label="Send message" disabled>
                <span class="material-symbols-outlined">send</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Profile -->
        <aside class="bg-surface-light rounded-2xl shadow-lg border border-gray-200 p-6">
          <div id="profile-panel" class="hidden flex-col items-center text-center">
            <div class="w-32 h-32 rounded-full overflow-hidden shadow bg-gray-100">
              <img id="profile-avatar" alt="Profile" class="w-full h-full object-cover" src="" />
            </div>
            <p id="profile-name" class="mt-4 text-lg font-semibold text-brand-blue-light">&nbsp;</p>
            <div class="flex items-center gap-2 mt-1">
              <span id="profile-status-dot" class="inline-flex h-2 w-2 rounded-full bg-gray-400"></span>
              <span id="profile-status-label" class="text-xs font-semibold text-text-muted-light">Offline</span>
            </div>
            <a id="profile-view-link" href="#" target="_blank" rel="noopener"
              class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-brand-blue-light text-white text-sm font-semibold shadow hover:shadow-md">
              <span class="material-symbols-outlined text-base">account_circle</span> View Profile
            </a>
            <p id="profile-location" class="text-sm text-text-muted-light mt-3 hidden"></p>
            <p id="profile-about" class="text-sm text-text-muted-light mt-3 leading-relaxed hidden"></p>
          </div>
          <div id="profile-empty" class="flex flex-col items-center justify-center text-center text-text-muted-light py-10">
            <span class="material-symbols-outlined text-4xl text-gray-300">person</span>
            <p class="mt-2 text-sm">Details appear here.</p>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <!-- New message modal -->
  <div id="new-message-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 px-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl overflow-hidden">
      <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
        <p class="text-lg font-semibold text-brand-blue-light">New message</p>
        <button id="close-new-message" class="p-1 rounded-md hover:bg-gray-100 text-text-muted-light" aria-label="Close">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>
      <div class="px-6 py-4">
        <div class="flex items-center gap-2 px-4 py-3 rounded-xl bg-gray-100 text-text-muted-light">
          <span class="material-symbols-outlined text-base">search</span>
          <input id="user-search-input" aria-label="Search users" class="w-full bg-transparent border-0 p-0 text-sm focus:ring-0 placeholder:text-text-muted-light" placeholder="Search people by name" type="search" autocomplete="off" />
        </div>
        <div id="user-search-results" class="mt-4 max-h-72 overflow-y-auto divide-y divide-gray-100"></div>
      </div>
    </div>
  </div>

  <!-- Shared per-message action menu -->
  <div id="message-menu" class="fixed hidden z-50 w-40 bg-white border border-gray-200 rounded-xl shadow-lg py-2 text-left text-text-light">
    <button data-action="reply" class="w-full text-left px-4 py-2 text-sm hover:bg-gray-50 flex items-center gap-2">
      <span class="material-symbols-outlined text-base">reply</span> Reply
    </button>
    <button data-action="copy" class="w-full text-left px-4 py-2 text-sm hover:bg-gray-50 flex items-center gap-2">
      <span class="material-symbols-outlined text-base">content_copy</span> Copy
    </button>
    <button data-action="delete" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2">
      <span class="material-symbols-outlined text-base">delete</span> Delete
    </button>
    <button data-action="report" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-transparent">
      <span class="material-symbols-outlined text-base">flag</span> <span data-report-label>Report</span>
    </button>
  </div>
</main>

@php
  $chatBootstrap = [
    'conversations' => $conversations,
    'activeConversationId' => (int) $selectedConversationId,
    'messages' => $selectedMessages,
    'participant' => $participant,
    'currentUserId' => auth()->id(),
    'routes' => [
      'threads' => route('chat.threads'),
      'usersSearch' => route('chat.users.search'),
      'openConversation' => route('chat.conversations.open'),
      'conversationsBase' => url('chat/conversations'),
      'membersBase' => url('members'),
      'heartbeat' => route('chat.heartbeat'),
    ],
  ];
@endphp
<script type="application/json" id="chat-bootstrap">
  @json($chatBootstrap)
</script>
@endsection
