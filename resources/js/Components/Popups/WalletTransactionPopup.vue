<script setup>
import { computed } from 'vue';
import Icon from '@/Components/Icon.vue';
import BaseModal from '@/Components/Modals/BaseModal.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    transaction: {
        type: Object,
        default: null
    }
});

const emit = defineEmits(['update:show']);

const formattedAmount = computed(() => {
    if (!props.transaction) return '';
    const amount = parseFloat(props.transaction.amount.replace(',', '')) || 0;
    const sign = (props.transaction.type === 'deposit' || props.transaction.type === 'payment_received' || props.transaction.type === 'withdrawal_refund') ? '+' : '-';
    return `${sign}€${Math.abs(amount).toFixed(2)}`;
});

const transactionDate = computed(() => {
    if (!props.transaction?.date) return '';
    const date = new Date(props.transaction.date);
    return new Intl.DateTimeFormat('en-US', { 
        month: 'long', 
        day: 'numeric', 
        year: 'numeric',
    }).format(date) + ' - ' + new Intl.DateTimeFormat('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        hour12: false
    }).format(date);
});

const handleDownloadReceipt = () => {
    if (props.transaction?.receipt_number) {
        window.open(route('transaction.receipt.download', props.transaction.receipt_number), '_blank');
    }
};

const handleDownloadInvoice = () => {
    if (props.transaction?.invoice_number) {
        window.open(route('transaction.invoice.download', props.transaction.invoice_number), '_blank');
    }
};

const getTransactionTypeIcon = (type) => {
    switch (type) {
        case 'deposit':
            return 'Arrow---Down';
        case 'withdraw':
            return 'Arrow---Up';
        case 'transaction_payment':
            return 'box-tick';
        case 'payment_received':
            return 'Arrow---Down';
        case 'withdrawal_refund':
            return 'Arrow---Down';
        case 'transaction_invoice':
            return 'invoice-2';
        case 'deal_payment':
            return 'box-tick';
        default:
            return 'wallet';
    }
};

const getTransactionTypeColor = (type) => {
    switch (type) {
        case 'deposit':
        case 'payment_received':
        case 'withdrawal_refund':
            return 'text-ex-success';
        case 'transaction_payment':
        case 'withdraw':
            return 'text-ex-error';
        case 'transaction_invoice':
            return 'text-ex-warning';
        case 'deal_payment':
            return 'text-ex-warning';
        default:
            return 'text-ex-gray4';
    }
};

const getStatusColor = (status) => {
    switch (status) {
        case 'completed':
            return 'text-ex-success';
        case 'pending':
            return 'text-ex-warning';
        case 'failed':
            return 'text-ex-error';
        default:
            return 'text-ex-gray4';
    }
};
</script>

<template>
    <BaseModal 
        :show="show" 
        @update:show="emit('update:show', $event)"
        :title="$t('dashboard.wallet.transactionDetails')"
        max-width="md"
    >
        <div v-if="transaction" class="space-y-6">
            <!-- Transaction Header -->
            <div class="flex items-center gap-4 p-4 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                <div :class="getTransactionTypeColor(transaction.type)">
                    <Icon :name="getTransactionTypeIcon(transaction.type)" size="xl" />
                </div>
                <div class="flex-1">
                    <h3 class="text-ex-black1 dark:text-ex-white font-bold text-lg">
                        {{ transaction.name }}
                    </h3>
                    <p class="text-ex-gray4 dark:text-ex-gray4 text-sm">
                        {{ transaction.description }}
                    </p>
                </div>
                <div class="text-right">
                    <div class="text-ex-black1 dark:text-ex-white font-bold text-xl">
                        {{ formattedAmount }}
                    </div>
                    <div :class="getStatusColor(transaction.status)" class="text-sm font-medium">
                        {{ $t(`dashboard.wallet.status.${transaction.status}`) }}
                    </div>
                </div>
            </div>

            <!-- Transaction Details -->
            <div class="space-y-4">
                <!-- Date -->
                <div class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                    <span class="text-ex-gray4 dark:text-ex-gray4">{{ $t('dashboard.wallet.transactionDate') }}:</span>
                    <span class="text-ex-black1 dark:text-ex-white font-semibold">
                        {{ transactionDate }}
                    </span>
                </div>

                <!-- Amount -->
                <div class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                    <span class="text-ex-gray4 dark:text-ex-gray4">{{ $t('dashboard.wallet.transactionAmount') }}:</span>
                    <span class="text-ex-black1 dark:text-ex-white font-bold text-lg">
                        {{ formattedAmount }}
                    </span>
                </div>

                <!-- Phone (if available) -->
                <div v-if="transaction.phone" class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                    <span class="text-ex-gray4 dark:text-ex-gray4">{{ $t('dashboard.wallet.transactionPhone') }}:</span>
                    <span class="text-ex-black1 dark:text-ex-white font-semibold">
                        {{ transaction.phone }}
                    </span>
                </div>

                <!-- Transaction Reference (if available) -->
                <div v-if="transaction.transaction_ref" class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                    <span class="text-ex-gray4 dark:text-ex-gray4">{{ $t('wallet.index.transactionRef') }}:</span>
                    <span class="text-ex-black1 dark:text-ex-white font-semibold">
                        #{{ transaction.transaction_ref }}
                    </span>
                </div>

                <!-- Product Name (if available) -->
                <div v-if="transaction.product_name" class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                    <span class="text-ex-gray4 dark:text-ex-gray4">{{ $t('dashboard.wallet.transactionProduct') }}:</span>
                    <span class="text-ex-black1 dark:text-ex-white font-semibold">
                        {{ transaction.product_name }}
                    </span>
                </div>

                <!-- Category (if available) -->
                <div v-if="transaction.category && transaction.category !== 'N/A'" class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                    <span class="text-ex-gray4 dark:text-ex-gray4">{{ $t('wallet.index.category') }}:</span>
                    <span class="text-ex-black1 dark:text-ex-white font-semibold">
                        {{ transaction.category }}
                    </span>
                </div>

                <!-- Seller Name (if available) -->
                <div v-if="transaction.seller_name" class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                    <span class="text-ex-gray4 dark:text-ex-gray4">{{ $t('chat.seller') }}:</span>
                    <span class="text-ex-black1 dark:text-ex-white font-semibold">
                        {{ transaction.seller_name }}
                    </span>
                </div>

                <!-- Buyer Name (if available) -->
                <div v-if="transaction.buyer_name" class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                    <span class="text-ex-gray4 dark:text-ex-gray4">{{ $t('chat.buyer') }}:</span>
                    <span class="text-ex-black1 dark:text-ex-white font-semibold">
                        {{ transaction.buyer_name }}
                    </span>
                </div>

                <!-- Bank Details (if available) -->
                <div v-if="transaction.bank_details" class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                    <span class="text-ex-gray4 dark:text-ex-gray4">{{ $t('wallet.index.bank') }}:</span>
                    <span class="text-ex-black1 dark:text-ex-white font-semibold">
                        {{ transaction.bank_details }} ({{ transaction.iban_last4 }})
                    </span>
                </div>

                <!-- Payment Method (if available) -->
                <div v-if="transaction.payment_method" class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                    <span class="text-ex-gray4 dark:text-ex-gray4">{{ $t('wallet.index.paymentMethod') }}:</span>
                    <span class="text-ex-black1 dark:text-ex-white font-semibold">
                        {{ transaction.payment_method }}
                    </span>
                </div>

                <!-- Expires At (if available) -->
                <div v-if="transaction.expires_at" class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                    <span class="text-ex-gray4 dark:text-ex-gray4">{{ $t('wallet.index.expiresAt') }}:</span>
                    <span class="text-ex-black1 dark:text-ex-white font-semibold">
                        {{ transaction.expires_at }}
                    </span>
                </div>

                <!-- Receipt Number (if available) -->
                <div v-if="transaction.receipt_number" class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                    <span class="text-ex-gray4 dark:text-ex-gray4">{{ $t('dashboard.wallet.receiptNumber') }}:</span>
                    <span class="text-ex-black1 dark:text-ex-white font-semibold">
                        {{ transaction.receipt_number }}
                    </span>
                </div>

                <!-- Invoice Number (if available) -->
                <div v-if="transaction.invoice_number" class="flex items-center justify-between p-3 bg-ex-gray1 dark:bg-ex-black3 rounded-xl">
                    <span class="text-ex-gray4 dark:text-ex-gray4">{{ $t('dashboard.wallet.invoiceNumber') }}:</span>
                    <span class="text-ex-black1 dark:text-ex-white font-semibold">
                        {{ transaction.invoice_number }}
                    </span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-4 pt-4">
                <!-- Download Receipt Button -->
                <button 
                    v-if="transaction.has_receipt && transaction.receipt_number"
                    @click="handleDownloadReceipt"
                    class="flex-1 bg-ex-success text-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-success/90 transition-colors duration-200 flex items-center justify-center gap-2"
                >
                    <Icon name="receipt" size="lg" />
                    {{ $t('dashboard.wallet.downloadReceipt') }}
                </button>

                <!-- Download Invoice Button -->
                <button 
                    v-if="transaction.has_invoice && transaction.invoice_number"
                    @click="handleDownloadInvoice"
                    class="flex-1 bg-ex-warning text-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-warning/90 transition-colors duration-200 flex items-center justify-center gap-2"
                >
                    <Icon name="invoice-2" size="lg" />
                    {{ $t('dashboard.wallet.downloadInvoice') }}
                </button>

                <!-- Close Button (if no download options) -->
                <button 
                    v-if="!transaction.has_receipt && !transaction.has_invoice"
                    @click="emit('update:show', false)"
                    class="flex-1 bg-ex-gray3 dark:bg-ex-black3 text-ex-black1 dark:text-ex-white font-semibold py-3 px-4 rounded-xl hover:bg-ex-gray2 dark:hover:bg-ex-black2 transition-colors duration-200"
                >
                    {{ $t('common.close') }}
                </button>
            </div>
        </div>
    </BaseModal>
</template> 