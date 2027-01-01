<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import LocationPicker from '@/components/LocationPicker.vue';
import UiButton from '@/components/UiButton.vue';
import UiTextField from '@/components/UiTextField.vue';
import PageHeader from '@/components/PageHeader.vue';
import PhotoField from '@/components/PhotoField.vue';
import { index, show, store, update } from '@/routes/instruments';
import type { Building, Instrument } from '@/types';

const props = defineProps<{ instrument: Instrument | null; locations: Building[] }>();

const form = useForm({
    name: props.instrument?.name ?? '',
    code: props.instrument?.code ?? '',
    inventory_number: props.instrument?.inventory_number ?? '',
    digital_resource: props.instrument?.digital_resource ?? '',
    calibration_date: props.instrument?.calibration_date ?? '',
    place_id: (props.instrument?.location?.place.id ?? '') as number | '',
    photo: null as File | null,
});

const back = props.instrument
    ? { label: props.instrument.name, href: show.url(props.instrument.id) }
    : { label: 'instruments', href: index.url() };

function submit() {
    // PHP only reads uploaded files from POST, so an update says PUT in a field.
    if (props.instrument) {
        form.transform((data) => ({ ...data, _method: 'put' })).post(update.url(props.instrument.id));
    } else {
        form.submit(store());
    }
}
</script>

<template>
    <PageHeader :title="instrument ? `Edit ${instrument.name}` : 'Add instrument'" :back />

    <section class="card">
        <form class="grid max-w-5xl gap-x-10 gap-y-6 lg:grid-cols-2" novalidate @submit.prevent="submit">
            <fieldset class="grid content-start gap-4">
                <legend class="mb-4 text-title-lg">Instrument</legend>
                <UiTextField v-model="form.name" label="Name" :error="form.errors.name" />
                <UiTextField
                    v-model="form.code"
                    label="Code"
                    autocapitalize="characters"
                    hint="Printed as a barcode: letters, digits, space and - . $ / + %"
                    :error="form.errors.code"
                />
                <UiTextField v-model="form.inventory_number" label="Inventory number" :error="form.errors.inventory_number" />
                <UiTextField
                    v-model="form.calibration_date"
                    label="Calibration date"
                    type="date"
                    :error="form.errors.calibration_date"
                />
                <UiTextField
                    v-model="form.digital_resource"
                    label="Digital resource"
                    hint="Link to the manual, or a file reference"
                    :error="form.errors.digital_resource"
                />
            </fieldset>

            <div class="grid content-start gap-8">
                <fieldset>
                    <legend class="mb-4 text-title-lg">Location</legend>
                    <LocationPicker
                        v-model="form.place_id"
                        :buildings="locations"
                        :current="instrument?.location"
                        :error="form.errors.place_id"
                    />
                </fieldset>
                <fieldset>
                    <legend class="mb-4 text-title-lg">Photo</legend>
                    <PhotoField v-model="form.photo" :current="instrument?.photo ?? null" :error="form.errors.photo" />
                </fieldset>
            </div>

            <div class="flex gap-2 border-t border-line pt-4 lg:col-span-2">
                <UiButton type="submit" :disabled="form.processing">
                    {{ instrument ? 'Save changes' : 'Add instrument' }}
                </UiButton>
                <UiButton variant="outlined" :href="back.href">Cancel</UiButton>
            </div>
        </form>
    </section>
</template>
