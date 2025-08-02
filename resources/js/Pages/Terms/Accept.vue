<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';
import AppLayout from '@/Layouts/AppLayout.vue';
import Icon from '@/Components/Icon.vue';

const props = defineProps({
    user: Object,
    termsVersion: String,
    hasAccepted: Boolean,
});

const termsContainer = ref(null);
const hasScrolledToBottom = ref(false);
const acceptButton = ref(null);
const isProcessing = ref(false);

const canAccept = computed(() => {
    return hasScrolledToBottom.value && !isProcessing.value;
});

const handleScroll = () => {
    if (!termsContainer.value) return;
    
    const { scrollTop, scrollHeight, clientHeight } = termsContainer.value;
    const isAtBottom = scrollTop + clientHeight >= scrollHeight - 10; // 10px tolerance
    
    if (isAtBottom && !hasScrolledToBottom.value) {
        hasScrolledToBottom.value = true;
    }
};

const acceptTerms = async () => {
    if (!canAccept.value) return;
    
    isProcessing.value = true;
    
    try {
        const response = await axios.post(route('terms.accept'), {
            scrolled_to_bottom: true,
        }, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
            }
        });
        
        // Success - redirect to dashboard
        window.location.href = '/dashboard';
        
    } catch (error) {
        console.error('Error accepting terms:', error);
        isProcessing.value = false;
    }
};

onMounted(() => {
    if (termsContainer.value) {
        termsContainer.value.addEventListener('scroll', handleScroll);
    }
});
</script>

<template>
    <AppLayout>
        <div class="min-h-screen bg-ex-gray0 dark:bg-ex-black4 pt-28">
            <div class="max-w-4xl mx-auto p-6">
                <!-- Header -->
                <div class="bg-white dark:bg-dark-ex-white rounded-3xl p-6 mb-6">
                    <div class="text-center">
                        <div class="text-ex-gray4 dark:text-ex-gray4 mb-4">
                            <Icon name="Document" size="4xl" />
                        </div>
                        <h1 class="text-3xl font-bold text-ex-black1 dark:text-ex-white mb-2">
                            Terms and Conditions
                        </h1>
                        <p class="text-ex-gray4 dark:text-ex-gray5">
                            Please read and accept our updated terms and conditions to continue using SafePocket
                        </p>
                        <div class="mt-4 p-3 bg-ex-warning/10 border border-ex-warning/20 rounded-xl">
                            <p class="text-ex-warning text-sm">
                                <Icon name="Warning" size="sm" class="inline mr-2" />
                                You must scroll to the bottom of the terms to accept them
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Terms Content -->
                <div class="bg-white dark:bg-dark-ex-white rounded-3xl p-6 mb-6">
                    <div 
                        ref="termsContainer"
                        class="max-h-96 overflow-y-auto pr-4 space-y-6 text-ex-black1 dark:text-ex-white"
                        style="scrollbar-width: thin; scrollbar-color: #cbd5e1 #f1f5f9;"
                    >
                        <div class="text-center mb-6">
                            <h2 class="text-2xl font-bold mb-2">Terms and Conditions of Using the SafePocket Platform</h2>
                            <p class="text-ex-gray4 dark:text-ex-gray5">Last Updated: July 31, 2025</p>
                        </div>

                        <p class="text-sm leading-relaxed">
                            Please read these Terms and Conditions carefully before using the SafePocket platform. Your use of this platform constitutes full acceptance of these terms.
                        </p>

                        <div class="space-y-4">
                            <section>
                                <h3 class="text-lg font-semibold mb-2">1. Platform Overview</h3>
                                <p class="text-sm leading-relaxed">
                                    SafePocket.eu is a digital platform developed and operated by DigiXpress OÜ (registry number 17068120), a company registered in Estonia with its legal address at Tedre tn 27-35, 11311 Tallinn.
                                </p>
                                <p class="text-sm leading-relaxed mt-2">
                                    This platform provides a secure environment for buying and selling physical goods between private users. SafePocket acts as a neutral intermediary, holding transaction funds in escrow and only releasing them after the buyer confirms receipt of the item.
                                </p>
                            </section>

                            <section>
                                <h3 class="text-lg font-semibold mb-2">2. User Verification (KYC)</h3>
                                <p class="text-sm leading-relaxed">
                                    All users must complete the Know Your Customer (KYC) process before being permitted to create or participate in transactions. Only verified users can engage in trades.
                                </p>
                                <p class="text-sm leading-relaxed mt-2">
                                    Only individuals aged 18 or older are allowed to register on the platform. Users who have not completed KYC will face transactional limitations, including restrictions on fund withdrawals and other advanced features. Registration of individuals under 16 is not allowed without the explicit legal consent of their guardian.
                                </p>
                            </section>

                            <section>
                                <h3 class="text-lg font-semibold mb-2">3. Transaction Process</h3>
                                <ol class="text-sm leading-relaxed list-decimal list-inside space-y-1">
                                    <li>The buyer and seller first agree on transaction terms.</li>
                                    <li>The buyer transfers funds to SafePocket via integrated payment gateways.</li>
                                    <li>The payment remains in escrow until the buyer confirms item delivery.</li>
                                    <li>Upon confirmation, the amount is transferred to the seller's wallet within SafePocket, from which it can only be withdrawn to a verified bank account.</li>
                                    <li>If the buyer does not respond within 2 business days of delivery, the SafePocket Review Team will evaluate the available evidence and, if justified, release the funds to the seller.</li>
                                    <li>In case of disputes, either party can open a dispute request, and SafePocket will mediate the issue fairly.</li>
                                    <li>Transactions can be initiated by either the buyer or the seller. Inviting the other party may be done via a public link or by searching for their account within the platform. All initiated transactions must be pre-approved by both parties. Abuse of this system, such as inviting users without prior agreement, may result in account suspension following investigation if reported by the invited party.</li>
                                </ol>
                            </section>

                            <section>
                                <h3 class="text-lg font-semibold mb-2">4. User Responsibilities</h3>
                                <ul class="text-sm leading-relaxed list-disc list-inside space-y-1">
                                    <li>Users are responsible for the accuracy of their personal, banking, and product-related information.</li>
                                    <li>Users must comply with Estonian and EU laws regarding the sale of goods.</li>
                                    <li>Fraud, harassment, use of false documents, illegal content, and money laundering are strictly prohibited.</li>
                                    <li>All communication and transaction activities must be conducted exclusively via the SafePocket platform.</li>
                                    <li>Users must protect their login credentials and use in-app security tools like strong passwords and two-factor authentication. In case of any security incidents, users must immediately contact +372 5550 6004 or email support@safepocket.eu.</li>
                                </ul>
                            </section>

                            <section>
                                <h3 class="text-lg font-semibold mb-2">5. Prohibited Items</h3>
                                <p class="text-sm leading-relaxed mb-2">The following items are banned from being traded on SafePocket:</p>
                                <ul class="text-sm leading-relaxed list-disc list-inside space-y-1">
                                    <li>Narcotics and psychotropic substances</li>
                                    <li>Firearms, weapons, and military equipment</li>
                                    <li>Stolen goods or items with unclear ownership</li>
                                    <li>Tobacco and alcohol</li>
                                    <li>Counterfeit goods or items violating IP rights</li>
                                    <li>Live animals</li>
                                    <li>Prescription medications without proper licenses</li>
                                    <li>Cryptocurrencies, tokens, or other blockchain-based assets</li>
                                    <li>Any goods or services prohibited under Estonian or EU law</li>
                                </ul>
                            </section>

                            <section>
                                <h3 class="text-lg font-semibold mb-2">6. Fees and Commissions</h3>
                                <p class="text-sm leading-relaxed">
                                    SafePocket applies a predefined fee for each transaction, shown clearly before confirmation. Fees vary by user type and transaction volume. Details are available on the Fees Page of the website.
                                </p>
                            </section>

                            <section>
                                <h3 class="text-lg font-semibold mb-2">7. Data Security and Processing</h3>
                                <p class="text-sm leading-relaxed">
                                    SafePocket complies with the General Data Protection Regulation (GDPR). Personal data—including identity verification, transaction history, and in-app messages—are protected at the highest level and stored only on servers located within the EU.
                                </p>
                                <ul class="text-sm leading-relaxed list-disc list-inside space-y-1 mt-2">
                                    <li>No user data is transferred to countries outside the EU.</li>
                                    <li>Data retention: User data will be retained as long as the account is active or as required by law (e.g., for accounting or legal obligations).</li>
                                    <li>Users have the right to request access, correction, deletion, restriction, or data portability as defined under GDPR.</li>
                                    <li>Inactive accounts with no open transactions and zero wallet balance will be deleted upon request, and permanently erased within 90 days of confirmation.</li>
                                    <li>Users may contact Estonia's Data Protection Inspectorate if they believe their data rights have been violated.</li>
                                    <li>For transparency, SafePocket may store usage analytics and session data using cookies as defined in the Cookie Policy.</li>
                                </ul>
                            </section>

                            <section>
                                <h3 class="text-lg font-semibold mb-2">8. Support and Dispute Resolution</h3>
                                <p class="text-sm leading-relaxed">
                                    In the event of a transaction issue, either party can initiate a dispute. The SafePocket Review Team will assess the case based on provided evidence.
                                </p>
                                <p class="text-sm leading-relaxed mt-2">To ensure effective dispute resolution:</p>
                                <ul class="text-sm leading-relaxed list-disc list-inside space-y-1">
                                    <li>All transaction terms must be clearly stated in the in-app chat.</li>
                                    <li>All agreements and updates must be documented within SafePocket's chat.</li>
                                    <li>Buyers must record a video of the parcel at the time of pickup from postal machines or offices, showing identifiable package details. Unboxing should also be filmed. If these are not provided, the burden of proof rests with the buyer.</li>
                                    <li>Buyers must deliver the item to the post office within the agreed timeframe and upload the shipping receipt.</li>
                                    <li>Sellers must ship the item as agreed, package it properly, and upload the postal receipt.</li>
                                </ul>
                                <p class="text-sm leading-relaxed mt-2">
                                    Failure to meet these conditions may result in liability for the affected party.
                                </p>
                            </section>

                            <section>
                                <h3 class="text-lg font-semibold mb-2">9. Intellectual Property</h3>
                                <p class="text-sm leading-relaxed">
                                    All content, including the SafePocket brand, logo, design, and system, is the property of DigiXpress OÜ. Unauthorized use is subject to legal action.
                                </p>
                            </section>

                            <section>
                                <h3 class="text-lg font-semibold mb-2">10. Terms Modification</h3>
                                <p class="text-sm leading-relaxed">
                                    SafePocket reserves the right to update these terms. Users will be notified via the platform. Continued use signifies agreement with updated terms.
                                </p>
                            </section>

                            <section>
                                <h3 class="text-lg font-semibold mb-2">11. Geographic Scope</h3>
                                <p class="text-sm leading-relaxed">
                                    Currently, SafePocket is only accessible from Estonian IP addresses. Future expansion to the Baltic, Scandinavian, and wider EU markets is planned.
                                </p>
                            </section>

                            <section>
                                <h3 class="text-lg font-semibold mb-2">12. Cookie Policy</h3>
                                <p class="text-sm leading-relaxed">
                                    SafePocket uses cookies and similar technologies to enhance the user experience, analyze site usage, and personalize content. By using the platform, users agree to the use of cookies in accordance with our Cookie Policy.
                                </p>
                            </section>

                            <section>
                                <h3 class="text-lg font-semibold mb-2">13. Contact Information</h3>
                                <p class="text-sm leading-relaxed">
                                    For any questions, please contact our support team at info@safepocket.eu.
                                </p>
                            </section>
                        </div>

                        <!-- Bottom indicator -->
                        <div class="text-center py-8 border-t border-ex-gray2 dark:border-ex-black1">
                            <div v-if="hasScrolledToBottom" class="text-ex-success">
                                <Icon name="Check" size="xl" class="inline mr-2" />
                                You have reached the bottom of the terms
                            </div>
                            <div v-else class="text-ex-gray4 dark:text-ex-gray5">
                                <Icon name="Arrow---Down" size="xl" class="inline mr-2" />
                                Please scroll to the bottom to continue
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Accept Button -->
                <div class="bg-white dark:bg-dark-ex-white rounded-3xl p-6">
                    <div class="text-center">
                        <button
                            ref="acceptButton"
                            @click="acceptTerms"
                            :disabled="!canAccept"
                            :class="[
                                'px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-200',
                                canAccept
                                    ? 'bg-ex-success text-white hover:bg-ex-success/90 cursor-pointer'
                                    : 'bg-ex-gray2 dark:bg-ex-black3 text-ex-gray5 cursor-not-allowed'
                            ]"
                        >
                            <Icon v-if="isProcessing" name="Loading-3" size="xl" class="animate-spin mr-2" />
                            <Icon v-else-if="canAccept" name="Check" size="xl" class="mr-2" />
                            <Icon v-else name="Lock-7" size="xl" class="mr-2" />
                            {{ isProcessing ? 'Processing...' : (canAccept ? 'I Accept the Terms and Conditions' : 'Scroll to Bottom to Accept') }}
                        </button>
                        
                        <p class="text-ex-gray4 dark:text-ex-gray5 text-sm mt-4">
                            By clicking "I Accept", you agree to be bound by these terms and conditions.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
/* Custom scrollbar styles */
.overflow-y-auto::-webkit-scrollbar {
    width: 8px;
}

.overflow-y-auto::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

.dark .overflow-y-auto::-webkit-scrollbar-track {
    background: #1e293b;
}

.dark .overflow-y-auto::-webkit-scrollbar-thumb {
    background: #475569;
}

.dark .overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #64748b;
}
</style> 