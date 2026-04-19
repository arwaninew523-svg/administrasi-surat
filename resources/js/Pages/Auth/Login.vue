<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    // Perbaikan sintaks form post
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <div class="mb-8 text-center">
            <h2 class="text-2xl font-bold text-indigo-900">Selamat Datang</h2>
            <p class="text-gray-500 text-sm mt-1">Silakan login untuk mengakses E-Arsip</p>
        </div>

        <div v-if="status" class="mb-4 text-sm font-medium text-green-600 bg-green-50 p-3 rounded-lg border border-green-200">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-5">
            <div>
                <InputLabel for="email" value="Alamat Email" class="text-indigo-900 font-semibold" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 p-2 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition duration-150"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="nama@email.com"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <div class="flex justify-between items-center">
                    <InputLabel for="password" value="Password" class="text-indigo-900 font-semibold" />
                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="text-xs text-indigo-600 p-2 hover:text-indigo-800 transition duration-150"
                    >
                        Lupa Password?
                    </Link>
                </div>

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 p-2 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition duration-150"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center cursor-pointer">
                    <Checkbox name="remember" v-model:checked="form.remember" class="text-indigo-600 focus:ring-indigo-500" />
                    <span class="ms-2 text-sm text-gray-600 hover:text-gray-900 transition duration-150">Ingat Saya</span>
                </label>
            </div>

            <div class="pt-2">
                <PrimaryButton
                    class="w-full justify-center py-3 bg-indigo-900 hover:bg-indigo-800 active:bg-indigo-950 text-base font-bold shadow-indigo-200 shadow-lg transition duration-150"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Masuk ke Sistem
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>