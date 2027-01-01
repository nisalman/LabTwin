<script setup lang="ts">
/** Personal details, shared by "Profile" and the user administration. */
import type { InertiaForm } from '@inertiajs/vue3';
import type { User } from '@/types';
import UiTextField from './UiTextField.vue';
import PhotoField from './PhotoField.vue';

export interface ProfileData {
    name: string;
    lname: string;
    email: string;
    position: string;
    age: string;
    phone: string;
    address: string;
    about: string;
    photo: File | null;
}

defineProps<{ user: User | null }>();
const form = defineModel<InertiaForm<ProfileData>>('form', { required: true });
</script>

<script lang="ts">
export const profileData = (user: User | null): ProfileData => ({
    name: user?.name ?? '',
    lname: user?.lname ?? '',
    email: user?.email ?? '',
    position: user?.position ?? '',
    age: user?.age ?? '',
    phone: user?.phone ?? '',
    address: user?.address ?? '',
    about: user?.about ?? '',
    photo: null,
});
</script>

<template>
    <div class="grid gap-4 sm:grid-cols-2">
        <PhotoField
            v-model="form.photo"
            round
            class="mb-2 sm:col-span-2"
            :current="user?.photo ?? null"
            :error="form.errors.photo"
        />
        <UiTextField v-model="form.name" label="First name" autocomplete="given-name" :error="form.errors.name" />
        <UiTextField v-model="form.lname" label="Last name" autocomplete="family-name" :error="form.errors.lname" />
        <UiTextField
            v-model="form.email"
            label="Email"
            type="email"
            autocomplete="email"
            class="sm:col-span-2"
            :error="form.errors.email"
        />
        <UiTextField v-model="form.position" label="Position" optional :error="form.errors.position" />
        <UiTextField v-model="form.age" label="Age" inputmode="numeric" optional :error="form.errors.age" />
        <UiTextField v-model="form.phone" label="Phone" type="tel" optional :error="form.errors.phone" />
        <UiTextField v-model="form.address" label="Address" optional :error="form.errors.address" />
        <div class="sm:col-span-2">
            <UiTextField v-model="form.about" label="About" multiline maxlength="255" optional :error="form.errors.about" />
        </div>
    </div>
</template>
