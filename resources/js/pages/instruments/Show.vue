<script setup lang="ts">
import { router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import ConfirmDelete, { type DeleteTarget } from '@/components/ConfirmDelete.vue';
import InstrumentPhoto from '@/components/InstrumentPhoto.vue';
import LocationPicker from '@/components/LocationPicker.vue';
import LocationSign from '@/components/LocationSign.vue';
import MdButton from '@/components/MdButton.vue';
import MdDialog from '@/components/MdDialog.vue';
import MdIcon from '@/components/MdIcon.vue';
import MdTextField from '@/components/MdTextField.vue';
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
    <section class="pane">
        <PageHeader :title="instrument.name" :back="{ label: 'instruments', href: index.url() }">
            <template v-if="signedIn">
                <MdButton variant="outlined" icon="edit" :href="edit.url(instrument.id)">Edit</MdButton>
                <MdButton
                    variant="danger-text"
                    icon="delete"
                    @click="deleting = { name: instrument.name, url: destroy.url(instrument.id) }"
                >
                    Delete
                </MdButton>
            </template>
        </PageHeader>

        <div class="grid items-start gap-6 lg:grid-cols-[3fr_2fr] lg:gap-10">
            <div>
                <LocationSign :location="instrument.location" />
                <div class="mt-4 flex flex-wrap gap-2">
                    <MdButton icon="move" @click="startMove">Move</MdButton>
                    <MdButton variant="tonal" icon="print" @click="printing = true">Print labels</MdButton>
                </div>

                <dl class="mt-8 grid gap-x-8 gap-y-5 sm:grid-cols-2">
                    <div>
                        <dt class="text-body text-on-surface-variant">Inventory number</dt>
                        <dd class="text-body-lg wrap-anywhere">{{ instrument.inventory_number }}</dd>
                    </div>
                    <div>
                        <dt class="text-body text-on-surface-variant">Calibration date</dt>
                        <dd class="text-body-lg">{{ formatDate(instrument.calibration_date) }}</dd>
                    </div>
                    <div>
                        <dt class="text-body text-on-surface-variant">Digital resource</dt>
                        <dd class="text-body-lg wrap-anywhere">
                            <a
                                v-if="resourceLink"
                                :href="resourceLink"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="text-primary underline underline-offset-2"
                            >
                                {{ instrument.digital_resource }}
                                <MdIcon name="external" size="1rem" class="align-[-0.15em]" />
                            </a>
                            <template v-else>{{ instrument.digital_resource }}</template>
                        </dd>
                    </div>
                    <div v-if="instrument.updated_at">
                        <dt class="text-body text-on-surface-variant">Last changed</dt>
                        <dd class="text-body-lg">{{ formatDateTime(instrument.updated_at) }}</dd>
                    </div>
                </dl>
            </div>

            <div class="grid gap-4 sm:max-lg:grid-cols-2">
                <InstrumentPhoto :photo="instrument.photo" :building-id="instrument.location?.building?.id" icon-size="4rem" class="aspect-[4/3] w-full rounded-lg" />
                <figure class="self-start rounded-lg bg-white p-4 text-center text-black">
                    <div v-if="barcode" class="[&>svg]:mx-auto [&>svg]:h-16 [&>svg]:w-full" v-html="barcode" />
                    <p v-else class="text-body">This code has characters that a barcode cannot show.</p>
                    <figcaption class="mt-2 text-title tabular-nums wrap-anywhere">{{ instrument.code }}</figcaption>
                </figure>
            </div>
        </div>
    </section>

    <MdDialog v-model:open="moving" :title="`Move ${instrument.name}`">
        <form v-if="locations" @submit.prevent="submitMove">
            <LocationPicker
                v-model="moveForm.place_id"
                :buildings="locations"
                :current="instrument.location"
                :error="moveForm.errors.place_id"
            />
            <div class="mt-6 flex justify-end gap-2">
                <MdButton variant="text" @click="moving = false">Cancel</MdButton>
                <MdButton type="submit" :disabled="moveForm.processing || !moveForm.place_id">Move here</MdButton>
            </div>
        </form>
    </MdDialog>

    <MdDialog v-model:open="printing" title="Print labels">
        <form @submit.prevent="print">
            <MdTextField
                v-model="count"
                label="Number of labels"
                type="number"
                min="1"
                max="200"
                inputmode="numeric"
                hint="Up to 200 at a time"
            />
            <div class="mt-6 flex justify-end gap-2">
                <MdButton variant="text" @click="printing = false">Cancel</MdButton>
                <MdButton type="submit">Preview labels</MdButton>
            </div>
        </form>
    </MdDialog>

    <ConfirmDelete v-model="deleting" />
</template>
