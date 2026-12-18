<script setup>
import { computed, ref, watch } from 'vue';

const props = defineProps({
  label: { type: String, default: 'Hình ảnh' },
  previewUrl: { type: String, default: '' },
  file: { type: [Object, File, null], default: null },
  accept: { type: String, default: 'image/jpeg,image/png,image/webp' },
  hint: { type: String, default: 'Chọn ảnh từ máy để thay thế ảnh hiện tại.' },
});

const emit = defineEmits(['update:file']);

const localPreview = ref('');
const fileInput = ref(null);

watch(
  () => props.file,
  (newFile) => {
    if (localPreview.value) {
      URL.revokeObjectURL(localPreview.value);
      localPreview.value = '';
    }
    if (newFile instanceof File) {
      localPreview.value = URL.createObjectURL(newFile);
    }
  }
);

const displayPreview = computed(() => localPreview.value || props.previewUrl || '');

const onFileChange = (event) => {
  const selected = event.target.files?.[0] || null;
  emit('update:file', selected);
};

const clearFile = () => {
  if (fileInput.value) fileInput.value.value = '';
  emit('update:file', null);
};
</script>

<template>
  <div class="space-y-1.5">
    <label class="block text-xs font-medium uppercase tracking-wider text-ink-soft">
      {{ label }}
    </label>

    <div class="flex flex-col sm:flex-row gap-4 items-center bg-void p-3 rounded-md border border-gold/20">
      <div class="w-28 h-20 rounded border border-gold/20 bg-surface overflow-hidden flex items-center justify-center shrink-0">
        <img v-if="displayPreview" :src="displayPreview" alt="Preview" class="w-full h-full object-cover" />
        <span v-else class="text-[11px] text-ink-muted">Chưa có ảnh</span>
      </div>

      <div class="flex-1 w-full space-y-1.5">
        <div class="flex flex-wrap items-center gap-2">
          <input
            ref="fileInput"
            type="file"
            :accept="accept"
            @change="onFileChange"
            class="block w-full text-xs text-ink-soft file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-gold file:text-void hover:file:bg-gold-bright cursor-pointer"
          />
          <button v-if="file" type="button" @click="clearFile" class="text-xs text-crimson-bright hover:underline">
            Hủy ảnh đã chọn
          </button>
        </div>
        <p class="text-[11px] text-ink-muted">{{ hint }}</p>
      </div>
    </div>
  </div>
</template>

