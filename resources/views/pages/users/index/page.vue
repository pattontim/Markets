<script setup lang="ts">
import { ArrowLeftIcon } from "@heroicons/vue/24/outline";

const props = defineProps<Pages.UsersIndexPage>();

const back = () => {
    if (props.back) {
        router.get(props.back);
    }

    window.history.back();
};
</script>

<template>
    <LayoutMain>
        <Head :title="`${toDisplayName(username)}'s Listings'`" />

        <button
            type="button"
            class="mb-4 flex w-fit items-center gap-1 rounded-sm bg-stone-800 px-3 py-1 text-white hover:bg-stone-700"
            @click="back()"
        >
            <ArrowLeftIcon class="size-5" />
            Back
        </button>

        <ListingTable>
            <EmptyTableRow v-if="!props.listings.data.length" />

            <template #header>
                <div class="flex justify-between">
                    <h2 class="text-lg font-bold">
                        <span class="whitespace-pre text-stone-500">{{
                            toDisplayName(username)
                        }}</span
                        >'s listings
                    </h2>

                    <BanControls
                        v-if="banUserId"
                        :key="banUserId"
                        :user-id="banUserId"
                        :name="toDisplayName(username)"
                        :banned="is_banned"
                    />
                </div>
            </template>

            <ListingTableRow
                v-for="l in listings.data"
                :key="l.id"
                :listing="l"
            >
                <template #default="{ listing }">
                    <ItemTableData :item="listing.item" />

                    <PriceTableData :listing="listing" />

                    <TimestampTableData :timestamp="listing.updatedAt" />

                    <NoteTableData :listing="listing" />

                    <ActionTableData :listing="listing" />
                </template>
            </ListingTableRow>

            <template v-if="listings.data.length" #footer>
                <Pagination :data="listings" />
            </template>
        </ListingTable>
    </LayoutMain>
</template>
