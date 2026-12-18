<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '../Layouts/AdminLayout.vue';

defineProps({
  stats: Object,
});
</script>

<template>

  <Head title="Dashboard" />
  <AdminLayout>
    <template #header>
      <h1 class="text-lg sm:text-xl font-medium text-ink">Dashboard</h1>
    </template>

    <div class="space-y-8">
      <!-- Stats cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <Link href="/admin/pages/menu" class="bg-surface p-5 rounded-lg transition-colors">
          <p class="text-xs uppercase tracking-wider text-ink-muted">Danh mục thực đơn</p>
          <p class="text-2xl font-semibold text-gold-bright mt-1.5">{{ stats.sections }}</p>
        </Link>
        <Link href="/admin/pages/menu" class="bg-surface p-5 rounded-lg transition-colors">
          <p class="text-xs uppercase tracking-wider text-ink-muted">Món đang phục vụ</p>
          <p class="text-2xl font-semibold text-gold-bright mt-1.5">{{ stats.available_items }} / {{ stats.items }}</p>
        </Link>
        <Link href="/admin/pages/home" class="bg-surface p-5 rounded-lg transition-colors">
          <p class="text-xs uppercase tracking-wider text-ink-muted">Ảnh thư viện</p>
          <p class="text-2xl font-semibold text-gold-bright mt-1.5">{{ stats.gallery }}</p>
        </Link>
        <Link href="/admin/pages/home" class="bg-surface p-5 rounded-lg transition-colors">
          <p class="text-xs uppercase tracking-wider text-ink-muted">Đánh giá hiển thị</p>
          <p class="text-2xl font-semibold text-gold-bright mt-1.5">{{ stats.reviews }}</p>
        </Link>
      </div>

      <!-- Quick Management Cards -->
      <div class="bg-surface rounded-lg p-6">
        <div class="pb-4 mb-5 border-b border-gold/15">
          <h2 class="text-base font-medium text-gold-bright">Quản lý nội dung từng trang</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          <Link href="/admin/pages/home" class="p-4 rounded-md bg-obsidian transition">
            <h3 class="text-sm font-medium text-ink">Trang chủ </h3>
            <p class="text-xs text-ink-muted mt-1">Banner, Spotlight, Om Os, Bếp trưởng, 6 Giá trị, Gallery &amp; Đánh
              giá.
            </p>
          </Link>
          <Link href="/admin/pages/menu" class="p-4 rounded-md bg-obsidian transition">
            <h3 class="text-sm font-medium text-ink">Thực đơn (Menu)</h3>
            <p class="text-xs text-ink-muted mt-1">Banner, toàn bộ Tasting/Tapas/À la Carte/Cocktails/Wine &amp; Bento.
            </p>
          </Link>
          <Link href="/admin/pages/take-away" class="p-4 rounded-md bg-obsidian transition">
            <h3 class="text-sm font-medium text-ink">Take Away</h3>
            <p class="text-xs text-ink-muted mt-1">Banner, 3 bước Bestil - Afhent - Enjoy &amp; khối Klar til
              afhentning.</p>
          </Link>
          <Link href="/admin/pages/kontakt" class="p-4 rounded-md bg-obsidian transition">
            <h3 class="text-sm font-medium text-ink">Liên hệ (Kontakt)</h3>
            <p class="text-xs text-ink-muted mt-1">Banner, bài báo ØsterbroLIV &amp; ảnh báo chí.</p>
          </Link>
          <Link href="/admin/settings" class="p-4 rounded-md bg-obsidian transition">
            <h3 class="text-sm font-medium text-ink">Cài đặt &amp; Links</h3>
            <p class="text-xs text-ink-muted mt-1">Link đặt bàn Tebi, Take Away, Instagram, Facebook &amp; Maps.</p>
          </Link>
          <Link href="/admin/opening-hours" class="p-4 rounded-md bg-obsidian transition">
            <h3 class="text-sm font-medium text-ink">Giờ mở cửa</h3>
            <p class="text-xs text-ink-muted mt-1">Đồng bộ lịch mở cửa cho Kontakt, Take Away &amp; Footer.</p>
          </Link>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>
