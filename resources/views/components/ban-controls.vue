<script setup lang="ts">
import { Dialog, DialogPanel, DialogTitle } from "@headlessui/vue";
import { NoSymbolIcon } from "@heroicons/vue/24/outline";

const props = defineProps<{
    userId: number;
    name: string;
    banned: boolean;
}>();

const open = ref(false);
const unit = ref(1440);
const amount = ref(1);
const form = useForm({
    banned_reason: "",
    duration_minutes: null as number | null,
});

function submit() {
    form.duration_minutes = unit.value ? amount.value * unit.value : null;
    form.post(route("ban.store", { user: props.userId }), {
        preserveScroll: true,
        onSuccess: () => {
            open.value = false;
            form.reset();
            amount.value = 1;
            unit.value = 1440;
        },
    });
}
</script>

<template>
    <BaseButton
        v-if="banned"
        variant="success"
        @click="
            router.delete(route('ban.destroy', { user: userId }), {
                preserveScroll: true,
            })
        "
    >
        Unban User
    </BaseButton>

    <BaseButton v-else variant="danger" @click="open = true">
        Ban User
    </BaseButton>

    <Dialog :open="open" class="relative z-50" @close="open = false">
        <div class="fixed inset-0 bg-black/75" />

        <div class="fixed inset-0 overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4">
                <DialogPanel
                    class="w-full max-w-md border-2 border-stone-700 bg-stone-900 p-5"
                >
                    <DialogTitle
                        class="flex items-center gap-2 text-xl font-semibold"
                    >
                        <NoSymbolIcon class="size-6 shrink-0 text-red-400" />
                        Ban {{ name }}?
                    </DialogTitle>

                    <p class="mt-2 text-stone-300">
                        This blocks trading on both the 2004 and 2005 Markets.
                    </p>

                    <form class="mt-4 space-y-4" @submit.prevent="submit">
                        <fieldset>
                            <legend class="mb-1 font-semibold">
                                Ban duration
                            </legend>

                            <div class="flex gap-2">
                                <input
                                    v-if="unit"
                                    v-model.number="amount"
                                    type="number"
                                    aria-label="Duration"
                                    min="1"
                                    :max="Math.floor(5256000 / unit)"
                                    required
                                    class="w-24 border-stone-600 bg-stone-950"
                                />

                                <select
                                    v-model="unit"
                                    aria-label="Duration unit"
                                    class="grow border-stone-600 bg-stone-950"
                                >
                                    <option :value="1">Minutes</option>

                                    <option :value="60">Hours</option>

                                    <option :value="1440">Days</option>

                                    <option :value="0">Permanent</option>
                                </select>
                            </div>

                            <p
                                v-if="form.errors.duration_minutes"
                                role="alert"
                                class="text-red-400"
                            >
                                {{ form.errors.duration_minutes }}
                            </p>
                        </fieldset>

                        <label class="block">
                            <span class="font-semibold">Message to player</span>
                            (optional)
                            <textarea
                                v-model="form.banned_reason"
                                rows="4"
                                maxlength="1000"
                                placeholder="Shown to this player on the Market during the ban."
                                class="mt-1 block w-full border-stone-600 bg-stone-950"
                            />

                            <span
                                v-if="form.errors.banned_reason"
                                role="alert"
                                class="text-red-400"
                                >{{ form.errors.banned_reason }}</span
                            >
                        </label>

                        <div class="flex justify-end gap-3">
                            <BaseButton @click="open = false"
                                >Cancel</BaseButton
                            >

                            <BaseButton
                                type="submit"
                                variant="danger"
                                :disabled="form.processing"
                            >
                                {{ unit ? "Confirm ban" : "Ban permanently" }}
                            </BaseButton>
                        </div>
                    </form>
                </DialogPanel>
            </div>
        </div>
    </Dialog>
</template>
