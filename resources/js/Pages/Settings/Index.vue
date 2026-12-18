<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
  settings: Array,
});

const form = useForm({
  settings: props.settings.map((s) => ({
    key: s.key,
    value: s.value ?? '',
    group: s.group,
  })),
});

const generalSettings = computed(() => form.settings.filter((s) => s.group !== 'links' && s.key !== 'phone_href'));
const linkSettings = computed(() => form.settings.filter((s) => s.group === 'links'));

const labels = {
  restaurant_name: 'Tên nhà hàng',
  address_street: 'Địa chỉ (Đường)',
  address_city: 'Thành phố / Mã bưu chính',
  phone: 'Số điện thoại',
  email: 'Email liên hệ',
  kitchen_note: 'Ghi chú giờ đóng bếp',
  footer_tagline: 'Mô tả ngắn ở Footer',
  booking_url: 'Link đặt bàn (Book bord — Tebi)',
  takeaway_url: 'Link đặt món Take Away (Bestil nu)',
  instagram_url: 'Link Instagram',
  facebook_url: 'Link Facebook',
  google_maps_url: 'Link nút Google Maps',
  google_maps_embed_url: 'Link Embed bản đồ Google Maps (iframe)',
  smiley_url: 'Link Kontrolrapport (FindSmiley)',
};

const submit = () => {
  form.put('/admin/settings', { preserveScroll: true });
};
</script>

<template>

  <Head title="Cài đặt chung" />
  <AdminLayout>
    <template #header>
      <h1 class="text-lg sm:text-xl font-medium text-ink">Cài đặt &amp; Quản lý Links</h1>
    </template>

    <form @submit.prevent="submit" class="space-y-6">
      <!-- General Info Card -->
      <section class="bg-surface rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15">
          <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">Thông tin nhà hàng</h2>
          <p class="text-xs text-ink-muted mt-0.5">Hiển thị ở Header, Footer, trang Take Away và trang Kontakt.</p>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
          <div v-for="item in generalSettings" :key="item.key"
            :class="{ 'md:col-span-2': item.key === 'footer_tagline' }">
            <label class="block text-xs font-medium uppercase tracking-wider text-ink-soft mb-1.5">
              {{ labels[item.key] || item.key }}
            </label>
            <input v-model="item.value" type="text"
              class="w-full px-3.5 py-2 rounded-md bg-void border border-gold/20 text-sm text-ink focus:outline-none focus:border-gold-bright" />
          </div>
        </div>
      </section>

      <!-- External Links Card -->
      <section class="bg-surface rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15">
          <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">Đường dẫn &amp; Liên kết (Links)
          </h2>
          <p class="text-xs text-ink-muted mt-0.5">Quản lý link đặt bàn, đặt món, mạng xã hội và bản đồ.</p>
        </div>
        <div class="p-6 space-y-4">
          <div v-for="item in linkSettings" :key="item.key">
            <label class="block text-xs font-medium uppercase tracking-wider text-ink-soft mb-1.5">
              {{ labels[item.key] || item.key }}
            </label>
            <input v-model="item.value" type="text"
              class="w-full px-3.5 py-2 rounded-md bg-void border border-gold/20 text-sm text-ink focus:outline-none focus:border-gold-bright" />
          </div>
        </div>

        <div class="px-6 py-4 bg-obsidian border-t border-gold/15 flex justify-end">
          <button type="submit" :disabled="form.processing"
            class="px-5 py-2 rounded-md bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase tracking-wider transition disabled:opacity-50">
            {{ form.processing ? 'Đang lưu...' : 'Lưu tất cả cài đặt' }}
          </button>
        </div>
      </section>
    </form>
  </AdminLayout>
</template>
