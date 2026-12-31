<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import MdButton from '@/components/MdButton.vue';
import MdSelect from '@/components/MdSelect.vue';
import MdTextField from '@/components/MdTextField.vue';
import PageHeader from '@/components/PageHeader.vue';
import ProfileFields, { profileData } from '@/components/ProfileFields.vue';
import { index, store, update } from '@/routes/users';
import type { Role, User } from '@/types';

const props = defineProps<{ user: User | null; roles: Role[] }>();

const form = useForm({
    ...profileData(props.user),
    role: (props.user?.role.value ?? 0) as number | '',
    password: '',
    password_confirmation: '',
});

const roleOptions = props.roles.map(({ value, label }) => ({ id: value, name: label }));

function submit() {
    const options = { onError: () => form.reset('password', 'password_confirmation') };

    // PHP only reads uploaded files from POST, so an update says PUT in a field.
    if (props.user) {
        form.transform((data) => ({ ...data, _method: 'put' })).post(update.url(props.user.id), options);
    } else {
        form.submit(store(), options);
    }
}
</script>

<template>
    <section class="pane">
        <PageHeader :title="user ? `Edit ${user.full_name}` : 'Add user'" :back="{ label: 'users', href: index.url() }" />

        <form class="grid max-w-5xl gap-x-10 gap-y-8 lg:grid-cols-[3fr_2fr]" novalidate @submit.prevent="submit">
            <ProfileFields :form="form" :user="user" />

            <fieldset class="grid content-start gap-4">
                <legend class="mb-4 text-title-lg">Access</legend>
                <MdSelect v-model="form.role" label="Role" :options="roleOptions" :error="form.errors.role" />
                <p class="px-4 text-body text-on-surface-variant">Admins also manage users, the imprint and backups.</p>
                <MdTextField
                    v-model="form.password"
                    :label="user ? 'New password' : 'Password'"
                    type="password"
                    autocomplete="new-password"
                    :optional="Boolean(user)"
                    :hint="user ? 'Leave empty to keep the current one' : 'At least 8 characters'"
                    :error="form.errors.password"
                />
                <MdTextField
                    v-model="form.password_confirmation"
                    label="Repeat password"
                    type="password"
                    autocomplete="new-password"
                    :optional="Boolean(user)"
                />
            </fieldset>

            <div class="flex gap-2 lg:col-span-2">
                <MdButton type="submit" :disabled="form.processing">{{ user ? 'Save changes' : 'Add user' }}</MdButton>
                <MdButton variant="text" :href="index.url()">Cancel</MdButton>
            </div>
        </form>
    </section>
</template>
