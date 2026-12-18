<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import ConfirmModal from '../Components/Admin/ConfirmModal.vue';

const page = usePage();
const mobileOpen = ref(false);
const accountMenuOpen = ref(false);
const accountMenuRef = ref(null);
const showFlash = ref(false);
let flashTimer = null;

const user = computed(() => page.props.auth?.user);
const flashSuccess = computed(() => page.props.flash?.success);
const flashError = computed(() => page.props.flash?.error);

watch(
  () => page.props.flash,
  (flash) => {
    if (flash?.success || flash?.error) {
      showFlash.value = true;
      if (flashTimer) clearTimeout(flashTimer);
      flashTimer = setTimeout(() => {
        showFlash.value = false;
      }, 4000);
    }
  },
  { immediate: true, deep: true }
);

const closeFlash = () => {
  showFlash.value = false;
  if (flashTimer) clearTimeout(flashTimer);
};

const handleClickOutside = (event) => {
  if (accountMenuRef.value && !accountMenuRef.value.contains(event.target)) {
    accountMenuOpen.value = false;
  }
};

onMounted(() => document.addEventListener('click', handleClickOutside));
onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside);
  if (flashTimer) clearTimeout(flashTimer);
});

const navGroups = [
  {
    title: 'Tổng quan',
    items: [
      { label: 'Dashboard', href: '/admin', match: (url) => url === '/admin' },
      { label: 'Cài đặt chung', href: '/admin/settings', match: (url) => url.startsWith('/admin/settings') },
      { label: 'Giờ mở cửa', href: '/admin/opening-hours', match: (url) => url.startsWith('/admin/opening-hours') },
    ],
  },
  {
    title: 'Nội dung từng trang',
    items: [
      { label: 'Trang chủ', href: '/admin/pages/home', match: (url) => url === '/admin/pages/home' },
      { label: 'Thực đơn (Menu)', href: '/admin/pages/menu', match: (url) => url === '/admin/pages/menu' },
      { label: 'Take Away', href: '/admin/pages/take-away', match: (url) => url === '/admin/pages/take-away' },
      { label: 'Liên hệ (Kontakt)', href: '/admin/pages/kontakt', match: (url) => url === '/admin/pages/kontakt' },
    ],
  },
];

const currentUrl = computed(() => page.url.split('?')[0]);

const logout = () => {
  accountMenuOpen.value = false;
  router.post('/admin/logout');
};
</script>

<template>
  <div class="min-h-screen flex bg-void text-ink">
    <!-- Mobile backdrop -->
    <div v-if="mobileOpen" class="fixed inset-0 z-30 bg-black/60 lg:hidden" @click="mobileOpen = false" />

    <!-- Sidebar -->
    <aside :class="[
      'fixed inset-y-0 left-0 z-40 w-64 h-screen bg-obsidian border-r border-gold/15 flex flex-col transition-transform duration-200 lg:translate-x-0',
      mobileOpen ? 'translate-x-0' : '-translate-x-full',
    ]">
      <div class="px-5 h-20 border-b border-gold/15 flex items-center justify-between shrink-0">
        <Link href="/admin" class="flex items-center">
          <img src="/assets/images/brand/logo-light.png" alt="Saigoner Bistro" class="h-14 w-auto object-contain" />
        </Link>
        <button type="button" class="lg:hidden text-ink-muted hover:text-ink text-2xl leading-none"
          @click="mobileOpen = false" aria-label="Đóng menu">
          &times;
        </button>
      </div>

      <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-6">
        <div v-for="group in navGroups" :key="group.title">
          <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-[0.14em] text-ink-muted">
            {{ group.title }}
          </p>
          <ul class="space-y-1">
            <li v-for="item in group.items" :key="item.href">
              <Link :href="item.href" @click="mobileOpen = false" :class="[
                'flex items-center justify-between px-3 py-2 rounded-md text-sm font-medium transition-colors',
                item.match(currentUrl)
                  ? 'bg-gold text-void font-semibold'
                  : 'text-ink-soft hover:bg-surface hover:text-ink',
              ]">
                <span>{{ item.label }}</span>
              </Link>
            </li>
          </ul>
        </div>
      </nav>
    </aside>

    <!-- Main content -->
    <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
      <header
        class="sticky top-0 z-20 bg-obsidian/95 backdrop-blur border-b border-gold/15 px-4 sm:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3 min-w-0">
          <button type="button" class="lg:hidden p-2 rounded text-gold-bright" @click="mobileOpen = true"
            aria-label="Mở menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
          <div class="truncate">
            <slot name="header">
              <h1 class="text-lg sm:text-xl font-medium text-ink">Quản trị nội dung</h1>
            </slot>
          </div>
        </div>

        <div class="flex items-center gap-3 shrink-0">
          <!-- Account Avatar Dropdown -->
          <div ref="accountMenuRef" class="relative">
            <button type="button" @click="accountMenuOpen = !accountMenuOpen"
              class="flex items-center p-1 rounded-full hover:bg-surface transition-colors focus:outline-none focus:ring-2 focus:ring-gold/40 cursor-pointer"
              aria-label="Tài khoản quản trị">
              <img src="/assets/images/brand/admin-avatar.svg" :alt="user?.name || 'Admin'"
                class="w-9 h-9 rounded-full object-cover" />
            </button>

            <div v-if="accountMenuOpen" class="absolute right-0 mt-2 w-60 bg-surface rounded-md shadow-xl py-2 z-50">
              <div class="px-4 py-2.5 border-b border-gold/15">
                <p class="text-sm font-medium text-ink truncate">{{ user?.name }}</p>
                <p class="text-xs text-ink-muted truncate">{{ user?.email }}</p>
              </div>
              <button type="button" @click="logout"
                class="w-full text-left px-4 py-2 text-sm text-ink-soft hover:bg-elevated hover:text-crimson-bright transition">
                Đăng xuất
              </button>
            </div>
          </div>
        </div>
      </header>

      <main class="flex-1 p-4 sm:p-8 max-w-6xl w-full mx-auto">
        <slot />
      </main>
    </div>

    <!-- Bottom-Right Toast Notification -->
    <Transition enter-active-class="transition duration-200 ease-out" enter-from-class="translate-y-3 opacity-0"
      enter-to-class="translate-y-0 opacity-100" leave-active-class="transition duration-150 ease-in"
      leave-from-class="translate-y-0 opacity-100" leave-to-class="translate-y-2 opacity-0">
      <div v-if="showFlash && (flashSuccess || flashError)"
        class="fixed bottom-5 right-5 z-50 w-[calc(100%-2.5rem)] max-w-sm" role="status" aria-live="polite">
        <div :class="[
          'bg-surface border-l-4 rounded-md shadow-xl px-4 py-3.5 flex items-start gap-3',
          flashError ? 'border-l-crimson-bright' : 'border-l-gold-bright',
        ]">
          <svg v-if="!flashError" class="w-5 h-5 text-gold-bright shrink-0 mt-0.5" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
          <svg v-else class="w-5 h-5 text-crimson-bright shrink-0 mt-0.5" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 9v2m0 4h.01M12 3a9 9 0 100 18 9 9 0 000-18z" />
          </svg>
          <p class="text-sm text-ink flex-1 leading-snug">
            {{ flashError || flashSuccess }}
          </p>
          <button type="button" @click="closeFlash" class="text-ink-muted hover:text-ink text-lg leading-none shrink-0"
            aria-label="Đóng thông báo">
            &times;
          </button>
        </div>
      </div>
    </Transition>

    <ConfirmModal />
  </div>
</template>
