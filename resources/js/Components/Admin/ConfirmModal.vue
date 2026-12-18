<script setup>
import { onBeforeUnmount, onMounted } from 'vue';
import { useConfirm } from '../../composables/useConfirm';

const { confirmState, resolveConfirm } = useConfirm();

const onKeydown = (e) => {
  if (e.key === 'Escape' && confirmState.open) {
    resolveConfirm(false);
  }
};

onMounted(() => document.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => document.removeEventListener('keydown', onKeydown));
</script>

<template>
  <div
    v-if="confirmState.open"
    class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm"
    @click.self="resolveConfirm(false)"
  >
    <div
      class="bg-surface rounded-lg shadow-2xl w-full max-w-md overflow-hidden"
      role="alertdialog"
      aria-modal="true"
    >
      <div class="px-6 py-4 border-b border-gold/15 flex items-center justify-between">
        <h3 class="text-base font-medium text-gold-bright">{{ confirmState.title }}</h3>
        <button
          type="button"
          @click="resolveConfirm(false)"
          class="text-ink-muted hover:text-ink text-2xl leading-none"
          aria-label="Đóng"
        >
          &times;
        </button>
      </div>

      <div class="p-6">
        <p class="text-sm text-ink-soft leading-relaxed">{{ confirmState.message }}</p>
      </div>

      <div class="px-6 py-4 bg-obsidian border-t border-gold/15 flex items-center justify-end gap-2">
        <button
          type="button"
          @click="resolveConfirm(false)"
          class="px-4 py-2 text-xs font-medium bg-surface rounded text-ink-soft hover:bg-elevated transition-colors"
        >
          {{ confirmState.cancelLabel }}
        </button>
        <button
          type="button"
          @click="resolveConfirm(true)"
          class="px-4 py-2 text-xs font-semibold uppercase tracking-wider bg-crimson hover:bg-crimson-bright text-ink rounded transition-colors"
        >
          {{ confirmState.confirmLabel }}
        </button>
      </div>
    </div>
  </div>
</template>

