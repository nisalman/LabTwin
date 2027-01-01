<script setup lang="ts">
import { router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import ConfirmDelete, { type DeleteTarget } from '@/components/ConfirmDelete.vue';
import InstrumentPhoto from '@/components/InstrumentPhoto.vue';
import LocationPicker from '@/components/LocationPicker.vue';
import LocationSign from '@/components/LocationSign.vue';
import UiButton from '@/components/UiButton.vue';
import UiDialog from '@/components/UiDialog.vue';
import UiIcon from '@/components/UiIcon.vue';
import UiTextField from '@/components/UiTextField.vue';
import PageHeader from '@/components/PageHeader.vue';
import { formatDate, formatDateTime } from '@/lib/format';
import { destroy, edit, index, labels, move } from '@/routes/instruments';
import type { Building, Instrument } from '@/types';

const props = defineProps<{ instrument: Instrument; barcode: string | null; locations?: Building[] }>();

const signedIn = computed(() => Boolean(usePage().props.auth.user));
const resourceLink = computed(() => (/^https?:\/\//i.test(props.instrument.digital_resource) ? props.instrument.digital_resource : null));

const moving = ref(false);
const moveForm = useForm<{ place_id: number | '' }>({ place_id: '' });

function startMove() {
    moveForm.place_id = props.instrument.location?.place.id ?? '';
    moveForm.clearErrors();
    router.reload({ only: ['locations'], onSuccess: () => (moving.value = true) });
}

const submitMove = () =>
    moveForm.submit(move(props.instrument.id), { preserveScroll: true, onSuccess: () => (moving.value = false) });

const printing = ref(false);
const count = ref('1');
const print = () => router.visit(labels.url(props.instrument.id, { query: { count: count.value } }));

const deleting = ref<DeleteTarget | null>(null);
</script>

<template>
    <PageHeader :title="instrument.name" :back="{ label: 'instruments', href: index.url() }">
        <template v-if="signedIn">
            <UiButton variant="outlined" icon="edit" :href="edit.url(instrument.id)">Edit</UiButton>
            <UiButton
                variant="danger-text"
                icon="delete"
                @click="deleting = { name: instrument.name, url: destroy.url(instrument.id) }"
            >
                Delete
            </UiButton>
        </template>
    </PageHeader>

    <div class="grid items-start gap-3 lg:grid-cols-[3fr_2fr]">
        <div class="grid gap-3">
            <section class="card flex flex-wrap items-start justify-between gap-4" aria-label="Location">
                <LocationSign :location="instrument.location" />
                <UiButton icon="move" @click="startMove">Move</UiButton>
            </section>

            <section class="card">
                <h2 class="mb-4 text-title-lg">Details</h2>
                <dl class="grid gap-x-8 gap-y-5 sm:grid-cols-2">
                <div>
                    <dt class="text-body-sm text-muted">Inventory number</dt>
                    <dd class="text-title wrap-anywhere">{{ instrument.inventory_number }}</dd>
                </div>
                <div>
                    <dt class="text-body-sm text-muted">Calibration date</dt>
                    <dd class="text-title">{{ formatDate(instrument.calibration_date) }}</dd>
                </div>
                <div>
                    <dt class="text-body-sm text-muted">Digital resource</dt>
                    <dd class="text-title wrap-anywhere">
                        <a
                            v-if="resourceLink"
                            :href="resourceLink"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="text-brand underline underline-offset-2"
                        >
                            {{ instrument.digital_resource }}
                            <UiIcon name="external" size="1rem" class="align-[-0.15em]" />
                        </a>
                        <template v-else>{{ instrument.digital_resource }}</template>
                    </dd>
                </div>
                <div v-if="instrument.updated_at">
                    <dt class="text-body-sm text-muted">Last changed</dt>
                    <dd class="text-title">{{ formatDateTime(instrument.updated_at) }}</dd>
                </div>
            </dl>
            </section>
        </div>

        <div class="grid gap-3 sm:max-lg:grid-cols-2">
            <section class="card" aria-label="Photo">
                <InstrumentPhoto
                    :photo="instrument.photo"
                    :building-id="instrument.location?.building?.id"
                    icon-size="4rem"
                    class="aspect-[4/3] w-full"
                />
            </section>
            <section class="card">
                <div class="mb-3 flex items-center justify-between gap-3">
                    <h2 class="text-title-lg">Label</h2>
                    <UiButton variant="outlined" icon="print" @click="printing = true">Print labels</UiButton>
                </div>
                <figure class="rounded-md border border-line bg-white p-4 text-center text-black">
                    <div v-if="barcode" class="[&>svg]:mx-auto [&>svg]:h-16 [&>svg]:w-full" v-html="barcode" />
                    <p v-else class="text-body-lg">This code has characters that a barcode cannot show.</p>
                    <figcaption class="mt-2 text-title tabular-nums wrap-anywhere">{{ instrument.code }}</figcaption>
                </figure>
            </section>
        </div>
    </div>

    <UiDialog v-model:open="moving" :title="`Move ${instrument.name}`">
        <form v-if="locations" @submit.prevent="submitMove">
            <LocationPicker
                v-model="moveForm.place_id"
                :buildings="locations"
                :current="instrument.location"
                :error="moveForm.errors.place_id"
            />
            <div class="mt-6 flex justify-end gap-2">
                <UiButton variant="outlined" @click="moving = false">Cancel</UiButton>
                <UiButton type="submit" :disabled="moveForm.processing || !moveForm.place_id">Move here</UiButton>
            </div>
        </form>
    </UiDialog>

    <UiDialog v-model:open="printing" title="Print labels">
        <form @submit.prevent="print">
            <UiTextField
                v-model="count"
                label="Number of labels"
                type="number"
                min="1"
                max="200"
                inputmode="numeric"
                hint="Up to 200 at a time"
            />
            <div class="mt-6 flex justify-end gap-2">
                <UiButton variant="outlined" @click="printing = false">Cancel</UiButton>
                <UiButton type="submit">Preview labels</UiButton>
            </div>
        </form>
    </UiDialog>

    <ConfirmDelete v-model="deleting" />
</template>
