<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminLayout from '../../Layouts/AdminLayout.vue';

const props = defineProps({
  hours: Array,
});

const form = useForm({
  hours: props.hours.map((h) => ({
    id: h.id,
    day_label: h.day_label,
    hours_text: h.hours_text,
    is_closed: !!h.is_closed,
  })),
});

const toggleClosed = (row) => {
  row.is_closed = !row.is_closed;
  if (row.is_closed) {
    row.hours_text = 'lukket';
  } else if (row.hours_text === 'lukket' || !row.hours_text) {
    row.hours_text = '17:00 - 21:30';
  }
};

const groupedPreview = computed(() => {
  const rows = form.hours;
  const groups = [];
  let i = 0;

  while (i < rows.length) {
    const isClosed = !!rows[i].is_closed;
    const hoursText = isClosed ? 'lukket' : (rows[i].hours_text || '').trim();
    let j = i;

    while (j + 1 < rows.length) {
      const nextClosed = !!rows[j + 1].is_closed;
      const nextHours = nextClosed ? 'lukket' : (rows[j + 1].hours_text || '').trim();
      if (nextClosed === isClosed && nextHours === hoursText) {
        j++;
      } else {
        break;
      }
    }

    groups.push({
      label: j > i ? `${rows[i].day_label} - ${rows[j].day_label}` : rows[i].day_label,
      hours: hoursText,
      is_closed: isClosed,
    });

    i = j + 1;
  }

  return groups;
});

const submit = () => {
  form.put('/admin/opening-hours', { preserveScroll: true });
};
</script>

<template>

  <Head title="Giờ mở cửa" />
  <AdminLayout>
    <template #header>
      <h1 class="text-lg sm:text-xl font-medium text-ink">Giờ mở cửa</h1>
    </template>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- 7-Day Editor -->
      <form @submit.prevent="submit" class="lg:col-span-7 bg-surface rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15">
          <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">Lịch mở cửa 7 ngày trong tuần</h2>
          <p class="text-xs text-ink-muted mt-0.5">Chỉnh trực tiếp tại đây - hệ thống tự động gộp các ngày giống nhau
            cho
            Footer &amp; Take Away.</p>
        </div>

        <div class="divide-y divide-gold/10">
          <div v-for="row in form.hours" :key="row.id"
            class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-4">
              <input v-model="row.day_label" type="text"
                class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm font-medium text-ink focus:outline-none focus:border-gold-bright" />
            </div>

            <div class="sm:col-span-5">
              <input v-model="row.hours_text" :disabled="row.is_closed" type="text" placeholder="VD: 17:00 - 21:30"
                class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink focus:outline-none focus:border-gold-bright disabled:opacity-45 disabled:cursor-not-allowed" />
            </div>

            <div class="sm:col-span-3 flex sm:justify-end">
              <button type="button" @click="toggleClosed(row)" :class="[
                'px-3 py-1.5 rounded text-xs font-medium border transition w-full sm:w-auto',
                row.is_closed
                  ? 'bg-crimson/20 border-crimson/50 text-crimson-bright'
                  : 'bg-void border-gold/25 text-gold-bright hover:bg-gold/10',
              ]">
                {{ row.is_closed ? 'Đóng cửa' : 'Mở cửa' }}
              </button>
            </div>
          </div>
        </div>

        <div class="px-6 py-4 bg-obsidian border-t border-gold/15 flex justify-end">
          <button type="submit" :disabled="form.processing"
            class="px-5 py-2 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase tracking-wider transition">
            {{ form.processing ? 'Đang lưu...' : 'Lưu giờ mở cửa' }}
          </button>
        </div>
      </form>

      <!-- Live Auto-Grouped Preview -->
      <aside class="lg:col-span-5 bg-surface rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15">
          <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">Xem trước tự động gộp</h2>
          <p class="text-xs text-ink-muted mt-0.5">Hiển thị tự động trên Footer &amp; trang Take Away.</p>
        </div>

        <div class="p-6 divide-y divide-gold/10">
          <div v-for="(item, idx) in groupedPreview" :key="idx"
            class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-4 text-sm">
            <span class="font-medium text-ink">{{ item.label }}</span>
            <span :class="item.is_closed ? 'text-crimson-bright italic' : 'text-ink-soft'">
              {{ item.hours }}
            </span>
          </div>
        </div>
      </aside>
    </div>
  </AdminLayout>
</template>
