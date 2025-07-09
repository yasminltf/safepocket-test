<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';
import { ref, watch } from 'vue';
import { Link } from '@inertiajs/vue3';
import TextInput from '@/Components/TextInput.vue';
import SystemMessage from '@/Components/Chat/SystemMessage.vue';
import ConfirmationPopup from '@/Components/Chat/Popups/ConfirmationPopup.vue';
import AddressPopup from '@/Components/Chat/Popups/AddressPopup.vue';
import PaymentPopup from '@/Components/Chat/Popups/PaymentPopup.vue';
import ShippingPopup from '@/Components/Chat/Popups/ShippingPopup.vue';
import ShippingReceiptPopup from '@/Components/Chat/Popups/ShippingReceiptPopup.vue';
import DeliveryConfirmationPopup from '@/Components/Chat/Popups/DeliveryConfirmationPopup.vue';
import { useI18n } from 'vue-i18n';
import ChatOptionsTooltip from "@/Components/Chat/ChatOptionsTooltip.vue";

const { t } = useI18n();

const props = defineProps({
    chat: {
        type: Object,
        default: () => ({
            id: 1,
            name: 'Arash',
            role: 'Buyer',
            phone: '+989336670092',
            avatar: 'https://i.pravatar.cc/150?img=1',
            product: 'MacBook Air 13-Inch With M2 Chip',
            price: '999.00',
            status: 'pending'
        })
    },
    messages: {
        type: Array,
        default: () => [
            {
                id: 1,
                type: 'system',
                title: 'Do you accept the transaction?',
                message: 'You Have Until 16:50 To Confirm The Transaction. Otherwise, The Transaction Will Be Automatically Canceled After The Specified Time.'
            },
            {
                id: 2,
                type: 'message',
                content: 'Hi Arash! Please Confirm The Transaction.',
                sender_id: 2,
                time: '16:50'
            },
            {
                id: 3,
                type: 'message',
                content: 'Hi David! Okay, I\'ll Confirm Now.',
                sender_id: 1,
                time: '16:50'
            }
        ]
    }
});

const newMessage = ref('');

const modalState = ref({
    confirmation: false,
    address: false,
    payment: false,
    shipping: false,
    shippingReceipt: false,
    deliveryConfirmation: false
});

const addresses = [
    {
        id: 1,
        type: 'Office',
        name: 'Arash Shahnazi',
        phone: '+372 5811 1950',
        address: 'Usa, Arizona, Phoenix, 410 W Ce...'
    },
    {
        id: 2,
        type: 'Home',
        name: 'Arash Shahnazi',
        phone: '+372 5811 1950',
        address: 'Usa, Arizona, Phoenix, 410 W Ce...'
    }
];

const sendMessage = () => {
    if (!newMessage.value.trim()) return;
    
    // Send message via API
    fetch(route('chat.send', props.chat.transaction_id), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            content: newMessage.value
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.message) {
            // Add the new message to the messages array
            props.messages.push(data.message);
            newMessage.value = '';
        }
    })
    .catch(error => {
        console.error('Error sending message:', error);
    });
};

const getStepClass = (step) => {
    if (step.active) {
        return 'text-ex-warning dark:text-dark-ex-warning';
    } else if (step.completed) {
        return 'text-ex-success dark:text-dark-ex-success';
    } else {
        return 'text-ex-gray4 dark:text-dark-ex-gray5';
    }
};

const steps = [
    {
        title: t('chat.steps.confirmation'),
        active: false,
        completed: true,
        modal: 'confirmation'
    },
    {
        title: t('chat.steps.buyerPayment'),
        active: false,
        completed: true,
        modal: 'payment'
    },
    {
        title: t('chat.steps.sellerSend'),
        active: false,
        completed: true,
        modal: 'shipping'
    },
    {
        title: t('chat.steps.buyerReceive'),
        active: true,
        completed: false,
        modal: 'deliveryConfirmation'
    },
    {
        title: t('chat.steps.completed'),
        active: false,
        completed: false,
        modal: 'completed'
    }
];

const toggleModal = (modalName) => {
    console.log('Toggling modal:', modalName);
    console.log('Current state:', modalState.value[modalName]);
    modalState.value[modalName] = !modalState.value[modalName];
    console.log('New state:', modalState.value[modalName]);
};

const handleStepClick = (step) => {
    console.log('Step clicked:', step);
    if (step.modal) {
        console.log('Opening modal:', step.modal);
        toggleModal(step.modal);
    }
};

const handleConfirmation = () => {
    console.log('Confirmation handled');
    toggleModal('confirmation');
    toggleModal('address');
    // Add your confirmation logic here
};

let isTooltipToggled = ref(false);

const reportProblem = (chatId) => {
    location.href = route('chat.show', chatId);
};

const editTransaction = () => {
    console.log('edit transaction');
};

const closeTransaction = () => {
    console.log('close transaction');
};

// Add debug watcher to see modal state changes
watch(modalState, (newState) => {
    console.log('Modal state changed:', newState);
}, { deep: true });
</script>

<template>
    <AppLayout hide-bottom-nav="true">
        <div class="relative">
            <!-- Wrapper for entire content -->
            <div class="flex flex-col h-screen bg-ex-black dark:bg-dark-ex-white">
                <!-- Header -->
                <div class="dark:bg-dark-ex-white bg-ex-black flex items-center justify-between mt-12 px-6 pb-4 pt-4 border-b dark:border-dark-ex-gray2 border-ex-black1">
                    <div class="flex items-center">
                        <Link :href="route('chat.index')" class="mr-4">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                                <Icon name="arrow-left" size="xl" />
                            </div>
                        </Link>
                        <div class="flex items-center">
                            <img :src="chat.avatar" class="w-10 h-10 rounded-full mr-3" :alt="chat.name" />
                            <div>
                                <h2 class="text-ex-black1 dark:text-dark-ex-black3 font-bold">{{ chat.name }}</h2>
                                <div class="flex items-center gap-1 text-xs text-ex-gray4 dark:text-dark-ex-gray5">
                                    <span>{{ $t('chat.' + chat.role.toLowerCase()) }}</span>
                                    <span>|</span>
                                    <span>{{ chat.phone }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-ex-black1 dark:text-dark-ex-black1">
                        <Icon name="more-square" size="xl" @click.prevent="isTooltipToggled = !isTooltipToggled" />
                    </div>

                    <ChatOptionsTooltip
                        :show="isTooltipToggled"
                        @report="reportProblem(chat.id)"
                        @editTransaction="editTransaction"
                        @closeTransaction="closeTransaction"/>
                </div>

                <!-- Product Info -->
                <div class="bg-ex-black dark:bg-dark-ex-white px-6 py-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5">
                                <Icon name="package-box-01" size="xl" />
                            </div>
                            <div>
                                <div class="text-ex-black1 dark:text-dark-ex-black3 font-semibold">{{ chat.product }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="text-ex-gray4 dark:text-dark-ex-gray5 font-semibold">${{ chat.price }}</div>
                            <div class="text-ex-success mt-1">
                                <Icon name="Edit-Square-3" size="xl" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chat Messages Area -->
                <div class="flex-1 overflow-y-auto px-6 py-4 bg-ex-gray1 dark:bg-dark-ex-gray1">
                    <template v-for="message in messages" :key="message.id">
                        <!-- System Message -->
                        <SystemMessage
                            v-if="message.type === 'system'"
                            :title="message.title"
                            :message="message.message"
                        />

                        <!-- Regular Message -->
                        <div v-else class="mb-8">
                            <div :class="[
                                'flex flex-col',
                                message.is_mine ? 'items-end' : 'items-start'
                            ]">
                                <!-- User Avatar and Name -->
                                <div class="flex items-center gap-2 mb-2">
                                    <template v-if="!message.is_mine">
                                        <img
                                            :src="chat.avatar"
                                            class="w-8 h-8 rounded-full"
                                            :alt="chat.name"
                                        />
                                        <span class="text-sm text-ex-black1 dark:text-dark-ex-black3">
                                            {{ chat.name }}
                                        </span>
                                    </template>
                                    <template v-else>
                                        <span class="text-sm text-ex-black1 dark:text-dark-ex-black3">
                                            You
                                        </span>
                                        <img
                                            :src="$page.props.auth.user.avatar"
                                            class="w-8 h-8 rounded-full"
                                            :alt="$page.props.auth.user.name"
                                        />
                                    </template>
                                </div>

                                <!-- Message Bubble -->
                                <div :class="[
                                    'max-w-[70%] rounded-2xl p-4 flex flex-row items-center gap-2',
                                    message.is_mine
                                        ? 'bg-ex-success'
                                        : 'bg-ex-black1 dark:bg-dark-ex-white'
                                ]">
                                    <div :class="[
                                        message.is_mine ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-gray1 dark:text-dark-ex-black3'
                                    ]">
                                        {{ message.content }}
                                    </div>
                                    <div :class="[
                                        'text-xs text-right mt-1',
                                        message.is_mine ? 'text-ex-black3 dark:text-dark-ex-black3' : 'text-ex-white dark:text-dark-ex-black3'
                                    ]">
                                        {{ message.time }}
                                        <Icon v-if="message.is_mine" name="tick-double" size="sm" class="ml-1" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Fixed Bottom Sections -->
                <div class="bg-ex-black dark:bg-dark-ex-gray1 mt-auto">
                    <!-- Progress Steps -->
                    <div class="px-6 py-4 border-t dark:border-dark-ex-gray2 border-ex-black">
                        <div class="overflow-x-auto scrollbar-hide">
                            <div class="flex items-center min-w-max gap-2">
                                <template v-for="(step, index) in steps" :key="index">
                                    <button
                                        @click="handleStepClick(step)"
                                        class="flex items-center gap-2 px-4 py-2 rounded-xl cursor-pointer transition-colors bg-ex-black1 dark:bg-dark-ex-white text-ex-black1 hover:bg-opacity-80"
                                        :class="getStepClass(step)"
                                    >
                                        <span class="text-xs whitespace-nowrap">{{ step.title }}</span>
                                    </button>
                                    <div v-if="index < steps.length - 1" class="text-ex-gray4 dark:text-dark-ex-gray5">
                                        <Icon name="right-arrow" size="sm" />
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Message Input -->
                    <div class="px-6 py-4 border-t dark:border-dark-ex-gray2 border-ex-black">
                        <div class="flex items-center gap-4">
                            <TextInput
                                v-model="newMessage"
                                type="text"
                                class="flex-1"
                                label="Message"
                                icon="attachment"
                                :placeholder="$t('chat.messagePlaceholder')"
                                @keyup.enter="sendMessage"
                            />
                            <button
                                @click="sendMessage"
                                class="text-ex-black1 dark:text-dark-ex-black1 rotate-45"
                            >
                                <Icon name="Send" size="xl" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Move modals to the end of AppLayout -->
        </div>

        <!-- Move modals here, directly under AppLayout -->
        <ConfirmationPopup
            :show="modalState.confirmation"
            time="16:50"
            :title="$t('chat.popups.confirmation.title')"
            :message="$t('chat.popups.confirmation.message', { time: '16:50' })"
            :confirm-text="$t('chat.popups.confirmation.confirm')"
            :refuse-text="$t('chat.popups.confirmation.refuse')"
            @close="toggleModal('confirmation')"
            @confirm="handleConfirmation"
            @refuse="toggleModal('confirmation')"
        />

        <AddressPopup
            :show="modalState.address"
            :addresses="addresses"
            :title="$t('chat.popups.address.title')"
            :message="$t('chat.popups.address.message')"
            :confirm-text="$t('chat.popups.address.confirm')"
            :refuse-text="$t('chat.popups.address.refuse')"
            @close="toggleModal('address')"
            @confirm="() => {
                toggleModal('address');
                // Add your confirm logic here
            }"
            @refuse="() => {
                toggleModal('address');
                // Add your refuse logic here
            }"
        />

        <PaymentPopup
            :show="modalState.payment"
            :price="chat.price"
            :title="$t('chat.popups.payment.title')"
            :message="$t('chat.popups.payment.message', { time: '16:50', price: chat.price })"
            :pay-text="$t('chat.popups.payment.pay')"
            :refuse-text="$t('chat.popups.payment.refuse')"
            @close="toggleModal('payment')"
            @pay="() => {
                toggleModal('payment');
                // Add your payment logic here
            }"
            @refuse="() => {
                toggleModal('payment');
                // Add your refuse logic here
            }"
        />

        <ShippingPopup
            :show="modalState.shipping"
            :seller-name="'David'"
            :title="$t('chat.popups.shipping.title')"
            :message="$t('chat.popups.shipping.message', { sellerName: 'David', time: '16:50' })"
            @close="toggleModal('shipping')"
        />

        <ShippingReceiptPopup
            :show="modalState.shippingReceipt"
            tracking-code="6624754"
            receipt-image="/path-to-receipt-image.jpg"
            :title="$t('chat.popups.shippingReceipt.title')"
            :tracking-label="$t('chat.popups.shippingReceipt.trackingCode')"
            :view-receipt-text="$t('chat.popups.shippingReceipt.viewReceipt')"
            @close="toggleModal('shippingReceipt')"
        />

        <DeliveryConfirmationPopup
            :show="modalState.deliveryConfirmation"
            :title="$t('chat.popups.deliveryConfirmation.title')"
            :message="$t('chat.popups.deliveryConfirmation.message')"
            :confirm-text="$t('chat.popups.deliveryConfirmation.confirm')"
            :report-problem-text="$t('chat.popups.deliveryConfirmation.reportProblem')"
            :upload-file-text="$t('chat.popups.deliveryConfirmation.uploadFile')"
            @close="toggleModal('deliveryConfirmation')"
            @confirm="() => {
                toggleModal('deliveryConfirmation');
                // Add your confirmation logic here
            }"
            @report-problem="() => {
                toggleModal('deliveryConfirmation');
                // Add your problem report logic here
            }"
            @upload-file="() => {
                // Add your file upload logic here
            }"
        />
    </AppLayout>
</template>

<style scoped>
.router-link-active {
    color: theme('colors.ex-info');
}

/* Hide scrollbar but keep functionality */
.scrollbar-hide {
    -ms-overflow-style: none;  /* IE and Edge */
    scrollbar-width: none;  /* Firefox */
}
.scrollbar-hide::-webkit-scrollbar {
    display: none;  /* Chrome, Safari and Opera */
}
</style>
