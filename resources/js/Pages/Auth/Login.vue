<script setup>
import { ref } from 'vue';
import { useForm, Head } from '@inertiajs/vue3';

const showPassword = ref(false);

const form = useForm({
  email: '',
  password: '',
});

const submit = () => {
  form.post('/admin/login');
};
</script>

<template>

  <Head title="Đăng nhập Admin" />
  <div class="min-h-screen flex items-center justify-center bg-void px-4">
    <div class="w-full max-w-md bg-surface rounded-lg p-8 shadow-2xl">
      <div class="flex justify-center mb-8">
        <img src="/assets/images/brand/logo-light.png" alt="Saigoner Bistro" class="h-20 w-auto object-contain" />
      </div>

      <form @submit.prevent="submit" class="space-y-5">
        <div>
          <label class="block text-xs font-medium uppercase tracking-wider text-ink-soft mb-1.5">Email</label>
          <input v-model="form.email" type="email" required autofocus
            class="w-full px-3.5 py-2.5 rounded-md bg-void border border-gold/20 text-ink focus:outline-none focus:border-gold-bright" />
          <div v-if="form.errors.email" class="text-crimson-bright text-xs mt-1">{{ form.errors.email }}</div>
        </div>

        <div>
          <label class="block text-xs font-medium uppercase tracking-wider text-ink-soft mb-1.5">Mật khẩu</label>
          <div class="relative">
            <input v-model="form.password" :type="showPassword ? 'text' : 'password'" required
              class="w-full pl-3.5 pr-10 py-2.5 rounded-md bg-void border border-gold/20 text-ink focus:outline-none focus:border-gold-bright" />
            <button type="button" @click="showPassword = !showPassword"
              :aria-label="showPassword ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'"
              class="absolute inset-y-0 right-0 px-3 flex items-center text-ink-muted hover:text-gold-bright transition">
              <svg v-if="!showPassword" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                <circle cx="12" cy="12" r="3" />
              </svg>
              <svg v-else class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path
                  d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
                <line x1="1" y1="1" x2="23" y2="23" />
              </svg>
            </button>
          </div>
        </div>

        <button type="submit" :disabled="form.processing"
          class="w-full py-2.5 px-4 rounded-md bg-gold hover:bg-gold-bright text-void font-semibold transition disabled:opacity-50">
          {{ form.processing ? 'Đang xử lý...' : 'Đăng nhập' }}
        </button>
      </form>
    </div>
  </div>
</template>
