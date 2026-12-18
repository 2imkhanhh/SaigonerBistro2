<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import ImageUploadField from '../../Components/Admin/ImageUploadField.vue';

const props = defineProps({
  blocks: Object,
});

const b = props.blocks || {};

const form = useForm({
  _method: 'put',
  blocks: {
    seo: {
      title: b.seo?.title ?? '',
      subtitle: b.seo?.subtitle ?? '',
    },
    hero: {
      title: b.hero?.title ?? '',
    },
    steps: {
      title: b.steps?.title ?? '',
      meta: {
        items: b.steps?.meta?.items ? JSON.parse(JSON.stringify(b.steps.meta.items)) : [],
      },
    },
    pickup: {
      title: b.pickup?.title ?? '',
      subtitle: b.pickup?.subtitle ?? '',
    },
  },
  files: {
    hero_image: null,
    pickup_image: null,
  },
});

const submit = () => {
  form.post('/admin/pages/take-away', {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      form.files.hero_image = null;
      form.files.pickup_image = null;
    },
  });
};
</script>

<template>
  <Head title="Quản lý Take Away" />
  <AdminLayout>
    <template #header>
      <h1 class="text-lg sm:text-xl font-medium text-ink">Trang Take Away</h1>
    </template>

    <form @submit.prevent="submit" class="space-y-6">
      <!-- 1. SEO & Banner -->
      <section class="bg-surface rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15">
          <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">1. SEO &amp; Banner đầu trang</h2>
        </div>
        <div class="p-6 space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Meta Title</label>
              <input v-model="form.blocks.seo.title" type="text" class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tiêu đề Banner (hỗ trợ &lt;span class="text-gold"&gt;)</label>
              <input v-model="form.blocks.hero.title" type="text" class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Meta Description</label>
            <textarea v-model="form.blocks.seo.subtitle" rows="2" class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink"></textarea>
          </div>
          <ImageUploadField
            label="Ảnh nền Banner"
            :preview-url="b.hero?.image_url"
            :file="form.files.hero_image"
            @update:file="form.files.hero_image = $event"
          />
        </div>
      </section>

      <!-- 2. 3 Steps -->
      <section class="bg-surface rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15">
          <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">2. Quy trình 3 bước (Bestil - Afhent - Enjoy)</h2>
        </div>
        <div class="p-6 space-y-4">
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tiêu đề khối</label>
            <input v-model="form.blocks.steps.title" type="text" class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
          </div>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div v-for="(step, idx) in form.blocks.steps.meta.items" :key="idx" class="p-4 rounded bg-obsidian space-y-3">
              <div class="flex gap-2">
                <input v-model="step.num" type="text" class="w-16 px-2.5 py-1.5 rounded bg-void border border-gold/20 text-sm text-gold-bright font-semibold" />
                <input v-model="step.title" type="text" class="flex-1 px-2.5 py-1.5 rounded bg-void border border-gold/20 text-sm text-ink" />
              </div>
              <textarea v-model="step.desc" rows="3" class="w-full px-2.5 py-1.5 rounded bg-void border border-gold/20 text-xs text-ink-soft"></textarea>
            </div>
          </div>
        </div>
      </section>

      <!-- 3. Pickup -->
      <section class="bg-surface rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">3. Khối Giờ lấy đồ (Klar til afhentning)</h2>
          <Link href="/admin/opening-hours" class="text-xs text-gold-bright hover:underline">Sửa bảng giờ mở cửa &rarr;</Link>
        </div>
        <div class="p-6 space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tiêu đề khối</label>
              <input v-model="form.blocks.pickup.title" type="text" class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Dòng giới thiệu số điện thoại</label>
              <input v-model="form.blocks.pickup.subtitle" type="text" class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
          </div>
          <ImageUploadField
            label="Ảnh minh họa món Take Away"
            :preview-url="b.pickup?.image_url"
            :file="form.files.pickup_image"
            @update:file="form.files.pickup_image = $event"
          />
        </div>
        <div class="px-6 py-4 bg-obsidian border-t border-gold/15 flex justify-end">
          <button type="submit" :disabled="form.processing" class="px-5 py-2 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase tracking-wider">
            {{ form.processing ? 'Đang lưu...' : 'Lưu toàn bộ trang Take Away' }}
          </button>
        </div>
      </section>
    </form>
  </AdminLayout>
</template>

