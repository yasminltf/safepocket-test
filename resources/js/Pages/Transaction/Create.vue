<script setup>
import { ref, computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import CategoryModal from '@/Components/Modals/CategoryModal.vue';
import AddBuyerModal from '@/Components/Modals/AddBuyerModal.vue';
import ShippingModal from '@/Components/Modals/ShippingModal.vue';
import DeliveryAddressModal from '@/Components/Modals/DeliveryAddressModal.vue';
import TextInput from '@/Components/TextInput.vue';
import PriceInput from '@/Components/PriceInput.vue';
import ProfileLayoutWithTabs from '@/Layouts/ProfileLayoutWithTabs.vue';

const steps = [
    { id: 'product', name: 'Product', icon: 'box-tick' },
    { id: 'parties', name: 'Parties', icon: 'profile-2user' },
    { id: 'delivery', name: 'Delivery', icon: 'truck-time' }
];

const currentStep = ref('parties');
const productData = ref({
    category: '',
    title: '',
    productLink: '',
    price: ''
});

const partiesData = ref({
    role: 'seller',
    buyer: null,
    seller: {
        id: 1,
        name: 'Emma Stone',
        username: '@Emmastone',
        avatar: 'https://i.pravatar.cc/300?img=1',
        verified: true
    },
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
    if (partiesData.value.role === 'buyer') {
        partiesData.value.seller = data.user;
    } else {
        partiesData.value.buyer = data.user;
    }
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
    <ProfileLayoutWithTabs 
        :title="'Create New Transaction'" 
        :tabs="steps" 
        :activeTab="currentStep"
        :backButtonRoute="route('profile.index')" 
    >
        <div class="min-h-screen bg-[#121212] text-white">
            <!-- Content -->
            <div class="p-4 overflow-y-auto h-[calc(100vh-180px)]">
                <!-- Product Step -->
                <div v-show="isCurrentStep('product')" class="space-y-4 pb-20">
                    <div class="bg-ex-black1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showCategoryModal = true">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <Icon name="Category-3" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">Category</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">{{ productData.category || 'Please Specify The Product Category Type.' }}</div>
                                </div>
                            </div>
                            <div :class="productData.category ? 'text-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                    </div>

                    
                    <div class="bg-ex-black1 dark:bg-dark-ex-white rounded-xl p-4">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <Icon name="Edit-Square-3" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">Title</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">Please Specify The Product Title.</div>
                                </div>
                            </div>
                            <div :class="productData.title ? 'text-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                        <TextInput
                            v-model="productData.title"
                            type="text"
                            label="Title"
                            placeholder="Enter product title"
                        />
                    </div>

                    <div class="bg-ex-black1 dark:bg-dark-ex-white rounded-xl p-4">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <Icon name="link-1" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">Product Link</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">Please Specify The Product Link.</div>
                                </div>
                            </div>
                            <div :class="productData.link ? 'text-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                        <TextInput
                            v-model="productData.link"
                            type="url"
                            label="Product Link"
                            placeholder="Enter product URL"
                        />                        
                    </div>

                    <div class="bg-ex-black1 dark:bg-dark-ex-white rounded-xl p-4">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <Icon name="money" size="2xl" class="text-gray-400" />
                                <div>
                                    <div class="text-ex-black3 dark:text-dark-ex-black3">Price</div>
                                    <div class="text-ex-black1 dark:text-dark-ex-gray5 text-xs font-semibold">Please Specify The Product Price.</div>
                                </div>
                            </div>
                            <div :class="productData.price ? 'text-ex-success' : 'text-ex-gray1 dark:text-dark-ex-gray3'">
                                <Icon name="Tick-Square" size="2xl" />
                            </div>
                        </div>
                        <PriceInput
                            v-model="productData.price"
                            label="Price"
                            placeholder="Enter product price"
                        />
                    </div>
                </div>

                <!-- Parties Step -->
                <div v-show="isCurrentStep('parties')" class="space-y-4 pb-20">
                    <div class="space-y-4 bg-ex-black1 dark:bg-dark-ex-white rounded-xl p-4">
                        <h2 class="text-sm font-semibold">My Role</h2>
                        <div class="flex gap-4 bg-ex-black1 dark:bg-dark-ex-gray1 rounded-xl p-1">
                            <button 
                                class="flex-1 py-3 rounded-xl text-center"
                                :class="partiesData.role === 'buyer' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white' : ''"
                                @click="partiesData.role = 'buyer'"
                            >
                                Buyer
                            </button>
                            <button 
                                class="flex-1 py-3 rounded-xl text-center"
                                :class="partiesData.role === 'seller' ? 'bg-ex-black2 dark:bg-dark-ex-white text-white' : ''"
                                @click="partiesData.role = 'seller'"
                            >
                                Seller
                            </button>
                        </div>

                        <div class="w-full h-[1px] bg-ex-black1 dark:bg-dark-ex-gray2"></div>

                        <!-- Current User Section -->
                        <div class="bg-ex-black1 dark:bg-dark-ex-white rounded-3xl p-4 border border-ex-black1 dark:border-dark-ex-gray2">
                            <div class="flex items-center gap-4">
                                <img :src="partiesData.seller.avatar" :alt="partiesData.seller.name" class="w-12 h-12 rounded-full border border-ex-black1 dark:border-dark-ex-gray2 p-0.5" />
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-medium text-white">{{ partiesData.seller.name }}</span>
                                        <div class="text-ex-success dark:text-dark-ex-success">
                                            <Icon v-if="partiesData.seller.verified" name="verify" size="sm" />
                                        </div>
                                    </div>
                                    <div class="text-sm text-gray-400">{{ partiesData.seller.username }}</div>
                                </div>
                                <div class="ml-auto text-ex-success">{{ partiesData.role === 'buyer' ? 'Buyer' : 'Seller' }}</div>
                            </div>
                        </div>
                        
                        <!-- Swap Icon -->
                        <div class="relative">
                            <div class="absolute left-1/2 -translate-x-1/2 -translate-y-1/2 z-10">
                                <div class="w-12 h-12 flex text-ex-success dark:text-dark-ex-success items-center justify-center bg-ex-black1 dark:bg-dark-ex-white border border-ex-black1 dark:border-dark-ex-gray2 rounded-3xl">
                                    <Icon name="Swap" size="2xl" />
                                </div>
                            </div>

                            <!-- Other Party Section -->
                            <div class="flex items-center gap-4 flex-col rounded-3xl border border-ex-black1 dark:border-dark-ex-gray2 pt-4">
                                <div v-if="partiesData.role === 'buyer' ? partiesData.seller : partiesData.buyer" 
                                    class="w-full bg-ex-black1 dark:bg-dark-ex-white rounded-xl p-4"
                                >
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <img :src="(partiesData.role === 'buyer' ? partiesData.seller : partiesData.buyer).avatar" 
                                                :alt="(partiesData.role === 'buyer' ? partiesData.seller : partiesData.buyer).name" 
                                                class="w-12 h-12 rounded-full border border-ex-black1 dark:border-dark-ex-gray2 p-0.5" 
                                            />
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <span class="font-medium text-white">{{ (partiesData.role === 'buyer' ? partiesData.seller : partiesData.buyer).name }}</span>
                                                    <div class="text-ex-success dark:text-dark-ex-success">
                                                        <Icon v-if="(partiesData.role === 'buyer' ? partiesData.seller : partiesData.buyer).verified" name="verify" size="sm" />
                                                    </div>
                                                </div>
                                                <div class="text-sm text-ex-gray5 dark:text-dark-ex-gray5">
                                                    {{ (partiesData.role === 'buyer' ? partiesData.seller : partiesData.buyer).username }}
                                                </div>
                                            </div>
                                            <button @click="showAddBuyerModal = true" 
                                                class="ml-auto text-ex-success dark:text-dark-ex-success"
                                            >
                                                <Icon name="Edit-Square" size="xl" />
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <button v-else 
                                    class="w-full bg-ex-black1 dark:bg-dark-ex-white rounded-xl p-4 flex items-center gap-4" 
                                    @click="showAddBuyerModal = true"
                                >
                                    <div class="w-12 h-12 rounded-full bg-ex-black2 dark:bg-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-gray5 p-0.5 border border-ex-black1 dark:border-dark-ex-gray2 flex items-center justify-center">
                                        <Icon name="Profile" size="2xl" />
                                    </div>
                                    <div class="flex-1 text-left">
                                        <div class="text-ex-black1 dark:text-dark-ex-black1">Add {{ partiesData.role === 'buyer' ? 'Seller' : 'Buyer' }}</div>
                                        <div class="text-ex-gray5 dark:text-dark-ex-gray5 text-sm">Please select a {{ partiesData.role === 'buyer' ? 'seller' : 'buyer' }} for transaction</div>
                                    </div>
                                </button>

                                <div class="w-[90%] h-[1px] bg-ex-black1 dark:bg-dark-ex-gray2 mx-auto"></div>

                                <div class="flex gap-4 w-full items-center justify-center bg-ex-black1 dark:bg-dark-ex-white rounded-xl p-4">
                                    <button 
                                        class="w-12 h-6 rounded-full relative"
                                        :class="partiesData.isPublic ? 'bg-ex-success dark:bg-dark-ex-success' : 'bg-ex-black2 dark:bg-dark-ex-gray1'"
                                        @click="partiesData.isPublic = !partiesData.isPublic"
                                    >
                                        <div 
                                            class="absolute w-5 h-5 rounded-full bg-white top-0.5"
                                            :class="partiesData.isPublic ? 'right-0.5' : 'left-0.5'"
                                        ></div>
                                    </button>
                                    <div>
                                        <div class="font-medium">Public Access Transaction</div>
                                        <div class="text-sm text-ex-gray1 dark:text-dark-ex-gray5">For Public Joining</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delivery Step -->
                <div v-show="isCurrentStep('delivery')" class="space-y-4 pb-20">
                    <div class="bg-ex-black1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showDeliveryAddressModal = true">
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

                    <div class="bg-ex-black1 dark:bg-dark-ex-white rounded-xl p-4 cursor-pointer" @click="showShippingModal = true">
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

                    <div class="bg-ex-black1 dark:bg-dark-ex-white rounded-xl p-4">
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

                    <div class="bg-ex-black1 dark:bg-dark-ex-white rounded-xl p-4">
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
            <div class="fixed bottom-0 left-0 right-0 p-4 rounded-t-3xl flex gap-4 bg-ex-black1 dark:bg-dark-ex-white">
                <button 
                    v-if="currentStep !== steps[0].id"
                    @click="handlePrevious"
                    class="flex-1 font-bold rounded-xl py-4 flex items-center justify-center gap-2"
                    :class="canProceed ? 'bg-ex-success dark:bg-dark-ex-success text-white' : 'bg-ex-gray1 dark:bg-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-gray4'"
                >
                    <Icon name="arrow-left" size="xl" />
                    Previous
                </button>
                <button 
                    @click="handleNext"
                    class="flex-1 font-bold rounded-xl py-4 flex items-center justify-center gap-2"
                    :disabled="!canProceed"
                    :class="canProceed ? 'bg-ex-success dark:bg-dark-ex-success text-white' : 'bg-ex-gray1 dark:bg-dark-ex-gray2 text-ex-black1 dark:text-dark-ex-gray4'"
                >
                    {{ currentStep === steps[steps.length - 1].id ? 'Create' : 'Next' }}
                    <Icon name="arrow-right-1" size="xl" v-if="currentStep !== steps[steps.length - 1].id" />
                </button>
            </div>
        </div>
    </ProfileLayoutWithTabs>

    <!-- Modals -->
    <CategoryModal 
        v-model:show="showCategoryModal"
        :initial-data="{ category: productData.category }"
        @save="handleCategorySelect"
    />

    <AddBuyerModal 
        v-model:show="showAddBuyerModal"
        :role="partiesData.role === 'buyer' ? 'Seller' : 'Buyer'"
        subtitle="Please Specify The User You Want To Add."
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