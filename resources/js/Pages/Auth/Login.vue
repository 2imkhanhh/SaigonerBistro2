<script setup>
import { useForm, Head } from '@inertiajs/vue3';

const form = useForm({
  email: '',
  password: '',
  remember: false,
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
          <input
            v-model="form.email"
            type="email"
            required
            autofocus
            class="w-full px-3.5 py-2.5 rounded-md bg-void border border-gold/20 text-ink focus:outline-none focus:border-gold-bright"
            placeholder="admin@saigonerbistro.dk"
          />
          <div v-if="form.errors.email" class="text-crimson-bright text-xs mt-1">{{ form.errors.email }}</div>
        </div>

        <div>
          <label class="block text-xs font-medium uppercase tracking-wider text-ink-soft mb-1.5">Mật khẩu</label>
          <input
            v-model="form.password"
            type="password"
            required
            class="w-full px-3.5 py-2.5 rounded-md bg-void border border-gold/20 text-ink focus:outline-none focus:border-gold-bright"
          />
        </div>

        <label class="flex items-center gap-2 text-sm text-ink-soft">
          <input v-model="form.remember" type="checkbox" class="rounded bg-void border-gold/30 accent-gold" />
          Ghi nhớ đăng nhập
        </label>

        <button
          type="submit"
          :disabled="form.processing"
          class="w-full py-2.5 px-4 rounded-md bg-gold hover:bg-gold-bright text-void font-semibold transition disabled:opacity-50"
        >
          {{ form.processing ? 'Đang xử lý...' : 'Đăng nhập' }}
        </button>
      </form>
    </div>
  </div>
</template>
