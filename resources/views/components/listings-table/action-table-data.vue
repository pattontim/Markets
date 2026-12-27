<script setup lang="ts">
import {
    PencilSquareIcon,
    ArrowTrendingUpIcon,
    CheckIcon,
    XMarkIcon,
    PauseIcon,
    PlayIcon,
} from "@heroicons/vue/24/outline/index.js";

const props = defineProps<{
    listing: Data.Listing.ListingData;
}>();

const typeVerb = computed(() => {
    return props.listing.type === "buy" ? "Bought" : "Sold";
});

const page = usePage();
const auth = useAuth();
const canEdit = computed(() =>
    !auth.value?.is_banned && props.listing.world === page.props.market.world,
);
const active = computed(() => canEdit.value && !props.listing.soldAt);
const currentUrl = computed(() => {
    const url = new URL(page.url, window.location.origin);
    url.searchParams.delete("redirect");
    return url.pathname + url.search + url.hash;
});
</script>

<template>
    <td v-if="listing.canManage" class="sm:px-1">
        <div class="flex flex-nowrap justify-end gap-1">
            <DropdownMenu>
                <DropdownItem
                    v-if="active"
                    :icon="ArrowTrendingUpIcon"
                    text-color="text-amber-400"
                    @click="
                        router.patch(
                            route('listing.bump', {
                                listing: listing,
                            }),
                            { preserveScroll: true },
                        )
                    "
                >
                    Bump
                </DropdownItem>

                <DropdownItem
                    v-if="active && !listing.pausedAt"
                    :icon="PauseIcon"
                    text-color="text-rose-500"
                    @click="
                        router.post(
                            route('listing.pause.store', {
                                listing: listing,
                            }),
                            { preserveScroll: true },
                        )
                    "
                >
                    Pause
                </DropdownItem>

                <DropdownItem
                    v-else-if="active && listing.pausedAt"
                    :icon="PlayIcon"
                    text-color="text-emerald-500"
                    @click="
                        router.delete(
                            route('listing.pause.destroy', {
                                listing: listing,
                            }),
                            { preserveScroll: true },
                        )
                    "
                >
                    Unpause
                </DropdownItem>

                <DropdownItem
                    v-if="active"
                    :icon="CheckIcon"
                    text-color="text-green-500"
                    @click="
                        router.visit(
                            route('listing.sale.store', {
                                listing,
                                redirect: currentUrl,
                            }),
                            { preserveScroll: true },
                        )
                    "
                >
                    Mark {{ typeVerb }}
                </DropdownItem>

                <DropdownItem
                    v-if="canEdit"
                    :icon="PencilSquareIcon"
                    text-color="text-amber-500"
                    @click="
                        router.visit(route('listings.edit', { listing }), {
                            preserveScroll: true,
                        })
                    "
                >
                    Edit
                </DropdownItem>

                <DropdownItem
                    :icon="XMarkIcon"
                    text-color="text-red-500"
                    @click="
                        router.visit(
                            route(`market.${listing.world}.listings.delete`, {
                                listing,
                                redirect: currentUrl,
                            }),
                            { preserveScroll: true },
                        )
                    "
                >
                    Remove
                </DropdownItem>
            </DropdownMenu>
        </div>
    </td>
</template>
