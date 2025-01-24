<script setup>
import { ref, computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import CategoryModal from '@/Components/Modals/CategoryModal.vue';
import AddBuyerModal from '@/Components/Modals/AddBuyerModal.vue';
import ShippingModal from '@/Components/Modals/ShippingModal.vue';
import DeliveryAddressModal from '@/Components/Modals/DeliveryAddressModal.vue';

const steps = [
    { id: 'product', label: 'Product', icon: 'box-tick' },
    { id: 'parties', label: 'Parties', icon: 'profile-2user' },
    { id: 'delivery', label: 'Delivery', icon: 'truck-time' }
];

const currentStep = ref('product');
const productData = ref({
    category: '',
    title: '',
    productLink: '',
    price: ''
});

const partiesData = ref({
    role: 'seller',
    buyer: null,
    isPublic: false
});

const deliveryData = ref({
    address: '',
    shipping: {
        payer: 'buyer',
        timeToPost: '2h',
        provider: null,
        cost: 0
    },
    timeToConfirm: '1h',
    description: '',
    files: []
});

const isCurrentStep = (step) => currentStep.value === step;

const goToStep = (step) => {
    currentStep.value = step;
};

const canProceed = computed(() => {
    switch (currentStep.value) {
        case 'product':
            return productData.value.category && 
                   productData.value.title && 
                   productData.value.price;
        case 'parties':
            return partiesData.value.role && 
                   (partiesData.value.isPublic || partiesData.value.buyer);
        case 'delivery':
            return deliveryData.value.address && 
                   deliveryData.value.shipping.provider &&
                   deliveryData.value.timeToConfirm;
        default:
            return false;
    }
});

const handleNext = () => {
    const currentIndex = steps.findIndex(step => step.id === currentStep.value);
    if (currentIndex < steps.length - 1) {
        currentStep.value = steps[currentIndex + 1].id;
    } else {
        // Submit transaction
        createTransaction();
    }
};

const handlePrevious = () => {
    const currentIndex = steps.findIndex(step => step.id === currentStep.value);
    if (currentIndex > 0) {
        currentStep.value = steps[currentIndex - 1].id;
    }
};

const createTransaction = () => {
    // TODO: Implement transaction creation
    console.log('Creating transaction with:', {
        product: productData.value,
        parties: partiesData.value,
        delivery: deliveryData.value
    });
};

// Add modal states
const showCategoryModal = ref(false);
const showAddBuyerModal = ref(false);
const showShippingModal = ref(false);
const showDeliveryAddressModal = ref(false);

// Add modal handlers
const handleCategorySelect = (data) => {
    productData.value.category = data.category;
};

const handleBuyerSelect = (data) => {
    partiesData.value.buyer = data.user;
};

const handleShippingSelect = (data) => {
    deliveryData.value.shipping = data;
};

const handleAddressSelect = (data) => {
    deliveryData.value.address = data.address;
};

const formatPrice = () => {
    if (productData.value.price) {
        // Convert to number and fix to 2 decimal places
        const formattedPrice = Number(productData.value.price).toFixed(2);
        // Update the value only if it's different to avoid cursor jumping
        if (formattedPrice !== productData.value.price) {
            productData.value.price = formattedPrice;
        }
    }
};
</script>

<template>
    <AppLayout>
        <div class="min-h-screen bg-[#121212] text-white">
            <!-- Header -->
            <div class="p-4 flex items-center justify-between border-b border-gray-800">
                <div class="flex items-center gap-4">
                    <button class="text-white">
                        <Icon name="arrow-left" size="2xl" />
                    </button>
                    <h1 class="text-xl font-bold">Create New Transaction</h1>
                </div>
                <button>
                    <Icon name="Info" size="2xl" />
                </button>
            </div>

            <!-- Steps -->
            <div class="flex justify-between px-4 py-6 border-b border-gray-800">
                <div v-for="(step, index) in steps" :key="step.id"
                    class="flex items-center gap-2"
                    :class="{ 'text-[#00FF85]': isCurrentStep(step.id) }"
                >
                    <Icon :name="step.icon" size="2xl" />
                    <span class="font-medium">{{ step.label }}</span>
                    <Icon v-if="index < steps.length - 1" name="arrow-right" size="xl" class="text-gray-600" />
                </div>
            </div>

            <!-- Content -->
            <div class="p-4 overflow-y-auto h-[calc(100vh-180px)]">
                <!-- Product Step -->
                <div v-show="isCurrentStep('product')" class="space-y-4 pb-20">
                    <div class="bg-[#1E1E1E] rounded-xl p-4 cursor-pointer" @click="showCategoryModal = true">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <Icon name="Category" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-sm text-gray-400">Category</div>
                                    <div class="text-white">{{ productData.category || 'Please Specify The Product Category Type.' }}</div>
                                </div>
                            </div>
                            <Icon name="Check" size="xl" class="text-[#00FF85]" v-if="productData.category" />
                        </div>
                    </div>

                    <div class="bg-[#1E1E1E] rounded-xl p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-4">
                                    <Icon name="Edit" size="2xl" class="text-gray-400 shrink-0" />
                                    <div class="w-full">
                                        <div class="text-sm text-gray-400">Title</div>
                                        <input 
                                            v-model="productData.title"
                                            type="text"
                                            placeholder="Please Enter The Product Name"
                                            class="w-full bg-transparent text-white focus:outline-none text-lg"
                                        />
                                    </div>
                                </div>
                            </div>
                            <div class="w-6 h-6 rounded-full border-2 border-gray-400 flex items-center justify-center shrink-0"
                                :class="{ 'bg-[#00FF85] border-[#00FF85]': productData.title }"
                            >
                                <Icon v-if="productData.title" name="Check" size="sm" class="text-black" />
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#1E1E1E] rounded-xl p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-4">
                                    <Icon name="Link" size="2xl" class="text-gray-400 shrink-0" />
                                    <div class="w-full">
                                        <div class="text-sm text-gray-400">Product Link</div>
                                        <input 
                                            v-model="productData.productLink"
                                            type="url"
                                            placeholder="Please Enter The Product Link"
                                            class="w-full bg-transparent text-white focus:outline-none text-lg"
                                        />
                                    </div>
                                </div>
                            </div>
                            <div class="w-6 h-6 rounded-full border-2 border-gray-400 flex items-center justify-center shrink-0"
                                :class="{ 'bg-[#00FF85] border-[#00FF85]': productData.productLink }"
                            >
                                <Icon v-if="productData.productLink" name="Check" size="sm" class="text-black" />
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#1E1E1E] rounded-xl p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-4">
                                    <Icon name="Wallet" size="2xl" class="text-gray-400 shrink-0" />
                                    <div class="w-full">
                                        <div class="text-sm text-gray-400">Price</div>
                                        <div class="flex items-center">
                                            <span class="text-white text-lg mr-2">€</span>
                                            <input 
                                                v-model="productData.price"
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                placeholder="0.00"
                                                class="w-full bg-transparent text-white focus:outline-none text-lg"
                                                @input="formatPrice"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="w-6 h-6 rounded-full border-2 border-gray-400 flex items-center justify-center shrink-0"
                                :class="{ 'bg-[#00FF85] border-[#00FF85]': productData.price }"
                            >
                                <Icon v-if="productData.price" name="Check" size="sm" class="text-black" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Parties Step -->
                <div v-show="isCurrentStep('parties')" class="space-y-4 pb-20">
                    <div class="space-y-4">
                        <h2 class="text-xl font-bold">My Role</h2>
                        <div class="flex gap-4">
                            <button 
                                class="flex-1 py-3 rounded-xl text-center"
                                :class="partiesData.role === 'buyer' ? 'bg-[#00FF85] text-white' : 'bg-[#1E1E1E] text-gray-400'"
                                @click="partiesData.role = 'buyer'"
                            >
                                Buyer
                            </button>
                            <button 
                                class="flex-1 py-3 rounded-xl text-center"
                                :class="partiesData.role === 'seller' ? 'bg-[#00FF85] text-white' : 'bg-[#1E1E1E] text-gray-400'"
                                @click="partiesData.role = 'seller'"
                            >
                                Seller
                            </button>
                        </div>

                        <div class="bg-[#1E1E1E] rounded-xl p-4">
                            <div class="flex items-center gap-4">
                                <img src="/path-to-avatar" alt="" class="w-12 h-12 rounded-full bg-gray-700" />
                                <div>
                                    <div class="font-medium">Emma Stone</div>
                                    <div class="text-sm text-gray-400">@Emmastone</div>
                                </div>
                                <div class="ml-auto text-[#00FF85]">{{ partiesData.role === 'buyer' ? 'Buyer' : 'Seller' }}</div>
                            </div>
                        </div>

                        <button class="w-full bg-[#1E1E1E] rounded-xl p-4 flex items-center gap-4" @click="showAddBuyerModal = true">
                            <div class="w-12 h-12 rounded-full bg-gray-700 flex items-center justify-center">
                                <Icon name="User" size="2xl" class="text-gray-400" />
                            </div>
                            <span class="text-[#00FF85]">Add {{ partiesData.role === 'buyer' ? 'Seller' : 'Buyer' }}</span>
                            <Icon name="Plus" size="xl" class="ml-auto text-[#00FF85]" />
                        </button>

                        <div class="flex items-center justify-between bg-[#1E1E1E] rounded-xl p-4">
                            <div>
                                <div class="font-medium">Public Access Transaction</div>
                                <div class="text-sm text-gray-400">For Public Joining</div>
                            </div>
                            <button 
                                class="w-12 h-6 rounded-full relative"
                                :class="partiesData.isPublic ? 'bg-[#00FF85]' : 'bg-gray-700'"
                                @click="partiesData.isPublic = !partiesData.isPublic"
                            >
                                <div 
                                    class="absolute w-5 h-5 rounded-full bg-white top-0.5"
                                    :class="partiesData.isPublic ? 'right-0.5' : 'left-0.5'"
                                ></div>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Delivery Step -->
                <div v-show="isCurrentStep('delivery')" class="space-y-4 pb-20">
                    <div class="bg-[#1E1E1E] rounded-xl p-4 cursor-pointer" @click="showDeliveryAddressModal = true">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <Icon name="Location" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-sm text-gray-400">Delivery Address</div>
                                    <div class="text-white">{{ deliveryData.address || 'Please Specify The Delivery Address.' }}</div>
                                </div>
                            </div>
                            <Icon name="Check" size="xl" class="text-[#00FF85]" v-if="deliveryData.address" />
                        </div>
                    </div>

                    <div class="bg-[#1E1E1E] rounded-xl p-4 cursor-pointer" @click="showShippingModal = true">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <Icon name="Truck" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-sm text-gray-400">Shipping/Post</div>
                                    <div class="text-white">{{ deliveryData.shipping.provider || 'Please Specify The Shipping Provider.' }}</div>
                                </div>
                            </div>
                            <Icon name="Check" size="xl" class="text-[#00FF85]" v-if="deliveryData.shipping.provider" />
                        </div>
                    </div>

                    <div class="bg-[#1E1E1E] rounded-xl p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <Icon name="Clock" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-sm text-gray-400">Time Left To Confirm Invitation</div>
                                    <select 
                                        v-model="deliveryData.timeToConfirm"
                                        class="bg-transparent text-white w-full focus:outline-none"
                                    >
                                        <option value="1h">1 Hour</option>
                                        <option value="2h">2 Hours</option>
                                        <option value="4h">4 Hours</option>
                                        <option value="8h">8 Hours</option>
                                        <option value="24h">24 Hours</option>
                                    </select>
                                </div>
                            </div>
                            <Icon name="Check" size="xl" class="text-[#00FF85]" v-if="deliveryData.timeToConfirm" />
                        </div>
                    </div>

                    <div class="bg-[#1E1E1E] rounded-xl p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <Icon name="Edit" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-sm text-gray-400">Description & File</div>
                                    <textarea 
                                        v-model="deliveryData.description"
                                        placeholder="Add a description..."
                                        class="bg-transparent text-white w-full focus:outline-none resize-none"
                                        rows="3"
                                    ></textarea>
                                </div>
                            </div>
                            <Icon name="Check" size="xl" class="text-[#00FF85]" v-if="deliveryData.description" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="fixed bottom-0 left-0 right-0 p-4 flex gap-4 bg-[#121212] border-t border-gray-800">
                <button 
                    v-if="currentStep !== steps[0].id"
                    @click="handlePrevious"
                    class="flex-1 bg-[#1E1E1E] text-white rounded-xl py-4 flex items-center justify-center gap-2"
                >
                    <Icon name="arrow-left" size="xl" />
                    Previous
                </button>
                <button 
                    @click="handleNext"
                    class="flex-1 bg-[#00FF85] text-white rounded-xl py-4 flex items-center justify-center gap-2"
                    :disabled="!canProceed"
                >
                    {{ currentStep === steps[steps.length - 1].id ? 'Create' : 'Next' }}
                    <Icon name="arrow-right" size="xl" v-if="currentStep !== steps[steps.length - 1].id" />
                </button>
            </div>
        </div>
    </AppLayout>

    <!-- Modals -->
    <CategoryModal 
        v-model:show="showCategoryModal"
        :initial-data="{ category: productData.category }"
        @save="handleCategorySelect"
    />

    <AddBuyerModal 
        v-model:show="showAddBuyerModal"
        @save="handleBuyerSelect"
    />

    <ShippingModal 
        v-model:show="showShippingModal"
        :initial-data="deliveryData.shipping"
        @save="handleShippingSelect"
    />

    <DeliveryAddressModal 
        v-model:show="showDeliveryAddressModal"
        :initial-data="{ address: deliveryData.address }"
        @save="handleAddressSelect"
    />
</template> 