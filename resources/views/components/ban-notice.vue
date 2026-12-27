<script setup lang="ts">
import { Dialog, DialogPanel, DialogTitle } from "@headlessui/vue";
import { NoSymbolIcon } from "@heroicons/vue/24/outline";

defineProps<{ user: Data.Shared.UserData }>();
const open = ref(usePage().component === "home/index/page");
</script>

<template>
    <button
        type="button"
        class="mb-4 flex w-full items-center justify-center gap-2 border border-red-900 bg-red-950/80 p-2 text-red-200"
        @click="open = true"
    >
        Trading suspended
        <span class="underline">View details</span>
    </button>

    <Dialog :open="open" class="relative z-50" @close="open = false">
        <div class="fixed inset-0 bg-black/75" />

        <div class="fixed inset-0 overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4">
                <DialogPanel
                    class="w-full max-w-lg space-y-4 border-2 border-red-900 bg-stone-900 p-6 shadow-xl"
                >
                    <DialogTitle
                        class="flex items-center gap-3 text-xl font-bold text-red-300"
                    >
                        <NoSymbolIcon class="size-7 shrink-0" />
                        {{
                            user.banned_until
                                ? "Temporary Market ban"
                                : "Permanent Market ban"
                        }}
                    </DialogTitle>

                    <p class="text-stone-200">
                        You can still browse both Markets, but you can’t post,
                        edit or bump listings.
                    </p>

                    <div
                        v-if="user.banned_reason"
                        class="border-l-4 border-red-800 bg-stone-950/70 p-4"
                    >
                        <p class="mb-1 text-sm font-semibold text-stone-400">
                            Message from a moderator
                        </p>

                        <p class="whitespace-pre-wrap break-words">
                            {{ user.banned_reason }}
                        </p>
                    </div>

                    <p v-if="user.banned_until" class="text-stone-300">
                        Trading resumes automatically on
                        <time
                            class="font-semibold text-amber-200"
                            :datetime="user.banned_until"
                            >{{
                                new Date(user.banned_until).toLocaleString(
                                    undefined,
                                    {
                                        dateStyle: "long",
                                        timeStyle: "long",
                                    },
                                )
                            }}</time
                        >.
                    </p>

                    <p class="text-stone-300">
                        To appeal, message
                        <strong class="text-white">redbracket</strong> on
                        Discord.
                    </p>

                    <div class="flex justify-end">
                        <BaseButton @click="open = false">Dismiss</BaseButton>
                    </div>
                </DialogPanel>
            </div>
        </div>
    </Dialog>
</template>
