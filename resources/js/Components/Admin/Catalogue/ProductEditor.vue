<script setup>
import ImageInput from '@/Components/Admin/ImageInput.vue';
import MoneyInput from '@/Components/Admin/MoneyInput.vue';
import RepeaterField from '@/Components/Admin/RepeaterField.vue';
import SortButtons from '@/Components/Admin/SortButtons.vue';
import TagInput from '@/Components/Admin/TagInput.vue';
import Confirm from '@/Components/Confirm.vue';
import InputError from '@/Components/InputError.vue';
import { Button } from '@/Components/ui/button';
import { Input } from '@/Components/ui/input';
import { Label } from '@/Components/ui/label';
import { Switch } from '@/Components/ui/switch';
import { Textarea } from '@/Components/ui/textarea';
import { Link, router, useForm } from '@inertiajs/vue3';
import { Trash2, Upload } from 'lucide-vue-next';
import { computed, ref } from 'vue';

/**
 * Product fields shared by Product/Create and Product/Edit. Posts to store,
 * or to update (with method spoofing, for file uploads) when `product` is given.
 */
const props = defineProps({
    product: { type: Object, default: null },
    categories: { type: Array, required: true },
});

const editing = !!props.product;

const form = useForm({
    category_id: props.product?.category_id ?? '',
    name: props.product?.name ?? '',
    slug: props.product?.slug ?? '',
    short_description: props.product?.short_description ?? '',
    description: props.product?.description ?? '',
    price: props.product ? Number(props.product.price) : null,
    compare_at_price: props.product?.compare_at_price
        ? Number(props.product.compare_at_price)
        : null,
    discount_percent: props.product?.discount_percent ?? '',
    image: null,
    card_color: props.product?.card_color ?? '',
    colors: props.product?.colors ?? [],
    sizes: props.product?.sizes ?? [],
    is_featured: props.product?.is_featured ?? false,
    is_best_seller: props.product?.is_best_seller ?? false,
    is_active: props.product?.is_active ?? true,
    initial_rating: props.product ? Number(props.product.initial_rating) : 5,
    gallery: [],
});

// What the "% off" ribbon will say when the field is left empty.
const suggestedDiscount = computed(() => {
    const price = Number(form.price);
    const was = Number(form.compare_at_price);
    if (!was || !price || was <= price) return null;
    return Math.round((1 - price / was) * 100);
});

const galleryInput = ref(null);
const chooseGallery = (event) => {
    form.gallery = Array.from(event.target.files ?? []);
};

const errorList = (prefix) =>
    Object.entries(form.errors)
        .filter(([key]) => key.startsWith(prefix))
        .map(([, message]) => message);

const submit = () => {
    const options = {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            form.reset('image', 'gallery');
            if (galleryInput.value) galleryInput.value.value = '';
        },
    };

    if (editing) {
        form.transform((data) => ({ ...data, _method: 'put' })).post(
            route('super_admin.products.update', props.product.id),
            options,
        );
    } else {
        form.post(route('super_admin.products.store'), options);
    }
};

const confirmImage = ref(null);
const pendingImage = ref(null);
const askRemoveImage = (image) => {
    pendingImage.value = image;
    confirmImage.value?.open();
};
const removeImage = () => {
    router.delete(
        route('super_admin.product-images.destroy', pendingImage.value.id),
        { preserveScroll: true, preserveState: true },
    );
};

const switches = [
    {
        key: 'is_active',
        label: 'Active',
        help: 'Shown and sold on the storefront.',
    },
    {
        key: 'is_featured',
        label: 'Featured',
        help: 'Leads the "Classic Favorites" carousel and the shop sidebar.',
    },
    {
        key: 'is_best_seller',
        label: 'Best seller',
        help: 'Leads the "Best Sellers" carousel on the home page.',
    },
];

const selectClass =
    'border-input bg-background mt-2 h-10 w-full rounded-md border px-3 text-sm focus-visible:ring-ring focus-visible:ring-2 focus-visible:outline-hidden';
</script>

<template>
    <form class="space-y-10" @submit.prevent="submit">
        <!-- Basics -->
        <section class="space-y-6">
            <h3 class="text-lg font-semibold">Details</h3>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <Label for="name">Name</Label>
                    <Input
                        id="name"
                        v-model="form.name"
                        class="mt-2"
                        required
                    />
                    <InputError :message="form.errors.name" class="mt-2" />
                </div>
                <div>
                    <Label for="slug">Slug</Label>
                    <Input
                        id="slug"
                        v-model="form.slug"
                        class="mt-2"
                        placeholder="Generated from the name"
                    />
                    <InputError :message="form.errors.slug" class="mt-2" />
                </div>
            </div>

            <div>
                <Label for="category_id">Category</Label>
                <select
                    id="category_id"
                    v-model="form.category_id"
                    :class="selectClass"
                >
                    <option value="">No category</option>
                    <option
                        v-for="category in categories"
                        :key="category.id"
                        :value="category.id"
                    >
                        {{ category.name }}
                    </option>
                </select>
                <InputError :message="form.errors.category_id" class="mt-2" />
            </div>

            <div>
                <Label for="short_description">Short description</Label>
                <Input
                    id="short_description"
                    v-model="form.short_description"
                    class="mt-2"
                    maxlength="255"
                />
                <p class="mt-1 text-xs text-gray-500">
                    One line under the name on product cards.
                </p>
                <InputError
                    :message="form.errors.short_description"
                    class="mt-2"
                />
            </div>

            <div>
                <Label for="description">Description</Label>
                <Textarea
                    id="description"
                    v-model="form.description"
                    rows="8"
                    class="mt-2"
                />
                <p class="mt-1 text-xs text-gray-500">
                    Plain text. Leave a blank line between paragraphs.
                </p>
                <InputError :message="form.errors.description" class="mt-2" />
            </div>
        </section>

        <!-- Pricing -->
        <section class="space-y-6">
            <h3 class="text-lg font-semibold">Pricing</h3>
            <div class="grid gap-6 sm:grid-cols-3">
                <MoneyInput
                    id="price"
                    v-model="form.price"
                    label="Price"
                    :error="form.errors.price"
                />
                <MoneyInput
                    id="compare_at_price"
                    v-model="form.compare_at_price"
                    label="Compare-at price"
                    help="The struck-through “was” price. Puts the product on Special Offers."
                    placeholder=""
                    nullable
                    :error="form.errors.compare_at_price"
                />
                <div>
                    <Label for="discount_percent">Discount %</Label>
                    <Input
                        id="discount_percent"
                        v-model="form.discount_percent"
                        type="number"
                        min="1"
                        max="99"
                        class="mt-2"
                        :disabled="!form.compare_at_price"
                        :placeholder="
                            suggestedDiscount
                                ? `Auto: ${suggestedDiscount}`
                                : ''
                        "
                    />
                    <p class="mt-1 text-xs text-gray-500">
                        The “% off” ribbon. Leave empty to work it out from the
                        prices.
                    </p>
                    <InputError
                        :message="form.errors.discount_percent"
                        class="mt-2"
                    />
                </div>
            </div>
        </section>

        <!-- Rating -->
        <section class="space-y-6">
            <h3 class="text-lg font-semibold">Rating</h3>
            <div class="grid gap-6 sm:grid-cols-3">
                <div>
                    <Label for="initial_rating">Starting rating</Label>
                    <Input
                        id="initial_rating"
                        v-model="form.initial_rating"
                        type="number"
                        min="0"
                        max="5"
                        step="0.1"
                        class="mt-2"
                    />
                    <InputError
                        :message="form.errors.initial_rating"
                        class="mt-2"
                    />
                </div>
                <p class="text-sm text-gray-500 sm:col-span-2 sm:pt-7">
                    Shown until the product has approved customer reviews; after
                    that the stars are the average of those reviews.
                    <template v-if="product?.reviews_count">
                        This product has {{ product.reviews_count }} approved
                        review{{ product.reviews_count === 1 ? '' : 's' }}.
                    </template>
                </p>
            </div>
        </section>

        <!-- Images -->
        <section class="space-y-6">
            <h3 class="text-lg font-semibold">Images</h3>
            <div class="grid gap-6 sm:grid-cols-2">
                <ImageInput
                    id="image"
                    v-model="form.image"
                    label="Main image"
                    :current="product?.image"
                    :error="form.errors.image"
                />
                <div>
                    <Label for="card_color">Card colour</Label>
                    <div class="mt-2 flex items-center gap-2">
                        <input
                            type="color"
                            :value="form.card_color || '#ffffff'"
                            class="h-10 w-12 cursor-pointer rounded border"
                            aria-label="Pick card colour"
                            @input="form.card_color = $event.target.value"
                        />
                        <Input
                            id="card_color"
                            v-model="form.card_color"
                            class="font-mono"
                            placeholder="#FFE4EC"
                        />
                    </div>
                    <p class="mt-1 text-xs text-gray-500">
                        Background tint behind the product on cards.
                    </p>
                    <InputError
                        :message="form.errors.card_color"
                        class="mt-2"
                    />
                </div>
            </div>

            <div>
                <p class="text-sm font-medium">Gallery</p>
                <p class="mt-1 text-xs text-gray-500">
                    Extra photos on the product page, after the main image.
                </p>
                <ul
                    v-if="product?.images?.length"
                    class="mt-3 flex flex-wrap gap-3"
                >
                    <li
                        v-for="(image, index) in product.images"
                        :key="image.id"
                        class="rounded-md border p-2"
                    >
                        <img
                            :src="image.path"
                            :alt="`Gallery image ${index + 1}`"
                            class="size-24 object-contain"
                        />
                        <div class="mt-1 flex items-center justify-between">
                            <SortButtons
                                :url="
                                    route(
                                        'super_admin.product-images.reorder',
                                        image.id,
                                    )
                                "
                                :label="`image ${index + 1}`"
                                :first="index === 0"
                                :last="index === product.images.length - 1"
                            />
                            <Button
                                type="button"
                                variant="ghost"
                                class="size-8 p-0 text-red-600"
                                :aria-label="`Remove image ${index + 1}`"
                                @click="askRemoveImage(image)"
                            >
                                <Trash2 class="size-4" />
                            </Button>
                        </div>
                    </li>
                </ul>
                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <input
                        id="gallery"
                        ref="galleryInput"
                        type="file"
                        multiple
                        accept="image/jpeg,image/png,image/webp"
                        class="sr-only"
                        @change="chooseGallery"
                    />
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        @click="galleryInput?.click()"
                    >
                        <Upload class="mr-1 size-4" /> Add photos
                    </Button>
                    <span
                        v-if="form.gallery.length"
                        class="text-sm text-gray-600"
                    >
                        {{ form.gallery.length }} photo(s) will be added when
                        you save.
                    </span>
                </div>
                <InputError
                    v-for="message in errorList('gallery')"
                    :key="message"
                    :message="message"
                    class="mt-2"
                />
            </div>
        </section>

        <!-- Options -->
        <section class="space-y-6">
            <h3 class="text-lg font-semibold">Options</h3>
            <RepeaterField
                v-model="form.colors"
                name="colors"
                label="Colours"
                help="Shoppers pick one on the product page. Leave empty for none."
                add-label="Add colour"
                :max="12"
                :fields="[
                    { key: 'name', label: 'Name', placeholder: 'Red' },
                    { key: 'hex', label: 'Colour', type: 'color' },
                ]"
                :errors="form.errors"
            />
            <TagInput
                id="sizes"
                v-model="form.sizes"
                label="Sizes"
                placeholder="S, M, L"
                :error="errorList('sizes')[0]"
            />
        </section>

        <!-- Visibility -->
        <section class="space-y-4">
            <h3 class="text-lg font-semibold">Visibility</h3>
            <div
                v-for="item in switches"
                :key="item.key"
                class="flex items-start gap-3"
            >
                <Switch
                    :id="item.key"
                    v-model="form[item.key]"
                    class="mt-0.5"
                />
                <div>
                    <Label :for="item.key">{{ item.label }}</Label>
                    <p class="text-xs text-gray-500">{{ item.help }}</p>
                </div>
            </div>
        </section>

        <div class="flex items-center gap-3 border-t pt-6">
            <Button type="submit" :disabled="form.processing">
                {{ editing ? 'Save changes' : 'Create product' }}
            </Button>
            <Button variant="ghost" as-child>
                <Link
                    :href="
                        product
                            ? route('super_admin.products.show', product.id)
                            : route('super_admin.products.index')
                    "
                    >Cancel</Link
                >
            </Button>
        </div>
    </form>

    <Confirm
        ref="confirmImage"
        title="Remove this photo?"
        description="It is deleted from the gallery straight away."
        confirm-text="Remove"
        @confirm="removeImage"
    />
</template>
