<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
  blocks: Array,
});

const pageTabs = [
  { slug: 'home', label: 'Trang chủ (Home)' },
  { slug: 'menu', label: 'Trang Menu' },
  { slug: 'take-away', label: 'Trang Take Away' },
  { slug: 'kontakt', label: 'Trang Kontakt' },
];

const blockLabels = {
  seo: 'SEO (Tiêu đề trình duyệt & Meta Description)',
  hero: 'Banner đầu trang (Hero)',
  om_os: 'Giới thiệu (Om Os)',
  chef_quote: 'Trích dẫn Bếp trưởng',
  saigoner_values: '6 Giá trị Saigoner',
  gallery_header: 'Tiêu đề Gallery & Đánh giá',
  cta_finale: 'Banner kêu gọi đặt bàn cuối trang (CTA)',
  steps: '3 Bước đặt món (Bestil - Afhent - Enjoy)',
  pickup: 'Khung Giờ lấy đồ (Klar til afhentning)',
  press_article: 'Bài báo',
};

const activePageSlug = ref('home');
const filteredBlocks = computed(() => props.blocks.filter((b) => b.page_slug === activePageSlug.value));

const editing = ref(null);
const form = useForm({
  _method: 'put',
  title: '',
  subtitle: '',
  body: '',
  meta: {},
  image: null,
  spotlight_image: null,
});

const startEdit = (block) => {
  editing.value = block;
  form.title = block.title ?? '';
  form.subtitle = block.subtitle ?? '';
  form.body = block.body ?? '';
  form.meta = block.meta ? JSON.parse(JSON.stringify(block.meta)) : {};
  form.image = null;
  form.spotlight_image = null;
};

const submit = () => {
  form.post(`/admin/pages/${editing.value.id}`, {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      editing.value = null;
    },
  });
};
</script>

<template>

  <Head title="Nội dung từng trang" />
  <AdminLayout>
    <template #header>
      <h1 class="text-lg sm:text-xl font-medium text-ink">Nội dung từng trang</h1>
    </template>

    <!-- Page Tabs -->
    <div class="flex flex-wrap gap-2 mb-6">
      <button v-for="tab in pageTabs" :key="tab.slug" type="button" @click="activePageSlug = tab.slug; editing = null"
        :class="[
          'px-4 py-2 rounded-md text-xs font-semibold uppercase tracking-wider transition',
          activePageSlug === tab.slug
            ? 'bg-gold text-void'
            : 'bg-surface text-ink-soft hover:text-ink',
        ]">
        {{ tab.label }}
      </button>
    </div>

    <!-- Blocks for Active Page -->
    <div class="space-y-4">
      <div v-for="block in filteredBlocks" :key="block.id" class="bg-surface rounded-lg overflow-hidden">
        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div class="flex items-center gap-4 min-w-0">
            <img v-if="block.image_url" :src="block.image_url" alt="" class="w-20 h-14 object-cover rounded shrink-0" />
            <div class="min-w-0">
              <div class="text-xs uppercase tracking-wider text-gold-bright">{{ blockLabels[block.block_key] ||
                block.block_key }}</div>
              <div class="font-medium text-ink truncate mt-0.5">{{ block.title || '(Không tiêu đề)' }}</div>
              <p v-if="block.subtitle" class="text-xs text-ink-muted truncate mt-0.5">{{ block.subtitle }}</p>
            </div>
          </div>
          <button @click="editing?.id === block.id ? (editing = null) : startEdit(block)" type="button"
            class="px-3.5 py-1.5 rounded bg-elevated hover:bg-gold/15 text-xs font-medium text-gold-bright shrink-0 transition">
            {{ editing?.id === block.id ? 'Đóng' : 'Chỉnh sửa' }}
          </button>
        </div>

        <form v-if="editing?.id === block.id" @submit.prevent="submit"
          class="p-6 bg-obsidian/60 border-t border-gold/15 space-y-5">
          <!-- Title -->
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">
              {{ block.block_key === 'seo' ? 'Meta Title (Tiêu đề tab trình duyệt)' : (block.block_key === 'chef_quote'
                ?
              'Tên tác giả (VD: Køkkenchef, Son Pham)' : 'Tiêu đề chính') }}
            </label>
            <input v-model="form.title" type="text"
              class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink focus:outline-none focus:border-gold-bright" />
          </div>

          <!-- Subtitle -->
          <div v-if="['seo', 'hero', 'gallery_header', 'pickup'].includes(block.block_key)">
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">
              {{
                block.block_key === 'seo'
                  ? 'Meta Description'
                  : block.block_key === 'gallery_header'
                    ? 'Tiêu đề khối Đánh giá khách hàng'
                    : block.block_key === 'hero' && block.page_slug === 'menu'
                      ? 'Tiêu đề khối Bento Gallery (Fra vores bord til dit)'
                      : 'Mô tả ngắn / Subtitle'
              }}
            </label>
            <textarea v-model="form.subtitle" rows="2"
              class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink focus:outline-none focus:border-gold-bright"></textarea>
          </div>

          <!-- Body -->
          <div v-if="['om_os', 'chef_quote', 'press_article'].includes(block.block_key)">
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">
              {{ block.block_key === 'press_article' ? 'Nội dung bài báo (hỗ trợ HTML)' : 'Nội dung chi tiết' }}
            </label>
            <textarea v-model="form.body" :rows="block.block_key === 'press_article' ? 12 : 6"
              class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink font-mono focus:outline-none focus:border-gold-bright"></textarea>
          </div>

          <!-- Press Author Meta -->
          <div v-if="block.block_key === 'press_article'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tác giả bài viết</label>
              <input v-model="form.meta.author" type="text"
                class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink focus:outline-none focus:border-gold-bright" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Email tác giả</label>
              <input v-model="form.meta.author_email" type="text"
                class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink focus:outline-none focus:border-gold-bright" />
            </div>
          </div>

          <!-- Home Hero Spotlight Card -->
          <div v-if="block.block_key === 'hero' && block.page_slug === 'home' && form.meta.spotlight_items"
            class="p-4 rounded-md bg-surface space-y-4">
            <h4 class="text-xs font-semibold uppercase tracking-wider text-gold-bright">Thẻ Menu nổi bật trên Banner
              (Spotlight Card)</h4>
            <div v-for="(spot, idx) in form.meta.spotlight_items" :key="idx"
              class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-[11px] text-ink-muted mb-1">Tên gói {{ idx + 1 }}</label>
                <input v-model="spot.name" type="text"
                  class="w-full px-3 py-1.5 rounded bg-void border border-gold/20 text-sm text-ink" />
              </div>
              <div>
                <label class="block text-[11px] text-ink-muted mb-1">Giá gói {{ idx + 1 }}</label>
                <input v-model="spot.price" type="text"
                  class="w-full px-3 py-1.5 rounded bg-void border border-gold/20 text-sm text-ink" />
              </div>
            </div>
            <div>
              <label class="block text-[11px] text-ink-muted mb-1">Thay ảnh món trên thẻ Spotlight (tùy chọn)</label>
              <input @change="form.spotlight_image = $event.target.files[0]" type="file" accept="image/*"
                class="text-xs text-ink-soft" />
            </div>
          </div>

          <!-- List Items (6 Saigoner values or 3 Take Away steps) -->
          <div v-if="form.meta?.items?.length" class="space-y-3">
            <h4 class="text-xs font-semibold uppercase tracking-wider text-gold-bright">Danh sách các mục con</h4>
            <div v-for="(item, idx) in form.meta.items" :key="idx" class="p-4 rounded-md bg-surface space-y-3">
              <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div>
                  <label class="block text-[11px] text-ink-muted mb-1">Số thứ tự</label>
                  <input v-model="item.num" type="text"
                    class="w-full px-3 py-1.5 rounded bg-void border border-gold/20 text-sm text-ink" />
                </div>
                <div class="sm:col-span-3">
                  <label class="block text-[11px] text-ink-muted mb-1">Tiêu đề mục</label>
                  <input v-model="item.title" type="text"
                    class="w-full px-3 py-1.5 rounded bg-void border border-gold/20 text-sm text-ink" />
                </div>
              </div>
              <div>
                <label class="block text-[11px] text-ink-muted mb-1">Mô tả</label>
                <textarea v-model="item.desc" rows="2"
                  class="w-full px-3 py-1.5 rounded bg-void border border-gold/20 text-sm text-ink"></textarea>
              </div>
            </div>
          </div>

          <!-- Main Image Upload -->
          <div v-if="['hero', 'om_os', 'chef_quote', 'cta_finale', 'pickup'].includes(block.block_key)">
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Thay ảnh nền / ảnh minh họa mới
              (tùy
              chọn)</label>
            <input @change="form.image = $event.target.files[0]" type="file" accept="image/*"
              class="text-xs text-ink-soft" />
          </div>

          <div class="flex justify-end gap-2 pt-2">
            <button @click="editing = null" type="button"
              class="px-4 py-2 rounded bg-elevated text-xs text-ink-soft">Hủy</button>
            <button type="submit" :disabled="form.processing"
              class="px-4 py-2 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase tracking-wider">
              {{ form.processing ? 'Đang lưu...' : 'Lưu thay đổi' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>
