<script setup>
import { useI18n } from 'vue-i18n';

const { t } = useI18n();

const props = defineProps({
    username: {
        type: String,
        default: null,
    },
    show: {
        type: Boolean,
        default: false,
    },
    transactionStatus: {
        type: String,
        default: null,
    },
    canOpenDispute: {
        type: Boolean,
        default: false,
    },
    canCloseTransaction: {
        type: Boolean,
        default: false,
    },
    isDispute: {
        type: Boolean,
        default: false,
    }
});

const emit = defineEmits(['report', 'open', 'editTransaction','closeTransaction', 'openDispute']);
let page = '';

let items = [
    {
        icon: '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">\n' +
            '<mask id="mask0_3271_73526" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="22" height="22">\n' +
            '<path d="M10.9987 20.1668C16.0404 20.1668 20.1654 16.0418 20.1654 11.0002C20.1654 5.9585 16.0404 1.8335 10.9987 1.8335C5.95703 1.8335 1.83203 5.9585 1.83203 11.0002C1.83203 16.0418 5.95703 20.1668 10.9987 20.1668Z" stroke="#717375" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>\n' +
            '<path d="M11 7.3335V11.9168" stroke="#717375" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>\n' +
            '<path d="M10.9961 14.6665H11.0043" stroke="#717375" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>\n' +
            '</mask>\n' +
            '<g mask="url(#mask0_3271_73526)">\n' +
            '<rect width="22" height="22" fill="white"/>\n' +
            '</g>\n' +
            '</svg>\n',
        text: props.isDispute ? t('dispute.viewDispute') : t('chat.tooltips.report'),
        event: props.isDispute ? 'open' : 'report',
    },
];

// if present it is chats list
if (props.username !== null)
{
    page = 'index';

    // For disputes, show "View Dispute" instead of "Chat with"
    if (props.isDispute) {
        items.push(
            {
                icon: '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">\n' +
                    '<mask id="mask0_722_41997" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="22" height="22">\n' +
                    '<path d="M14.6105 11.3778H14.6187" stroke="#717375" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>\n' +
                    '<path d="M10.9347 11.3778H10.9429" stroke="#717375" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>\n' +
                    '<path d="M7.2589 11.3778H7.26715" stroke="#717375" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>\n' +
                    '<path fill-rule="evenodd" clip-rule="evenodd" d="M17.4805 17.4809C14.68 20.2827 10.5308 20.888 7.13615 19.318C6.635 19.1162 3.3914 20.0145 2.68759 19.3116C1.98379 18.6077 2.88289 15.3636 2.68115 14.8624C1.11047 11.4682 1.71663 7.31755 4.51805 4.51667C8.09421 0.939105 13.9043 0.939105 17.4805 4.51667C21.064 8.09976 21.0566 13.9042 17.4805 17.4809Z" stroke="#717375" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>\n' +
                    '</mask>\n' +
                    '<g mask="url(#mask0_722_41997)">\n' +
                    '<rect width="22" height="22" fill="white"/>\n' +
                    '</g>\n' +
                    '</svg>\n',
                text: t('dispute.viewDispute'),
                event: 'open',
            }
        );
    } else {
        items.push(
            {
                icon: '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">\n' +
                    '<mask id="mask0_722_41997" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="22" height="22">\n' +
                    '<path d="M14.6105 11.3778H14.6187" stroke="#717375" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>\n' +
                    '<path d="M10.9347 11.3778H10.9429" stroke="#717375" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>\n' +
                    '<path d="M7.2589 11.3778H7.26715" stroke="#717375" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>\n' +
                    '<path fill-rule="evenodd" clip-rule="evenodd" d="M17.4805 17.4809C14.68 20.2827 10.5308 20.888 7.13615 19.318C6.635 19.1162 3.3914 20.0145 2.68759 19.3116C1.98379 18.6077 2.88289 15.3636 2.68115 14.8624C1.11047 11.4682 1.71663 7.31755 4.51805 4.51667C8.09421 0.939105 13.9043 0.939105 17.4805 4.51667C21.064 8.09976 21.0566 13.9042 17.4805 17.4809Z" stroke="#717375" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>\n' +
                    '</mask>\n' +
                    '<g mask="url(#mask0_722_41997)">\n' +
                    '<rect width="22" height="22" fill="white"/>\n' +
                    '</g>\n' +
                    '</svg>\n',
                text: t('chat.tooltips.chatWith') + props.username,
                event: 'open',
            }
        );
    }
}

// if username not present, then it is in conversation page
else
{
    page = 'show';

    items.push(
        {
            icon: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">\n' +
                '<path d="M12.75 2.75H7.66992C4.66992 2.75 2.75 4.89 2.75 7.92V16.09C2.75 19.09 4.63992 21.25 7.66992 21.25H16.33C19.33 21.25 21.25 19.11 21.25 16.09V10.93" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>\n' +
                '<path d="M16.2973 3.41373L20.8576 7.98401M9.92662 9.73563L17.397 2.26517C18.3038 1.35621 19.8516 1.34723 20.7673 2.26517L21.9874 3.47525C22.9026 4.39809 22.9026 5.93262 21.9874 6.85546L14.4769 14.3559C14.0717 14.7634 13.5215 14.9936 12.9468 14.996H9.22656L9.31659 11.2157C9.32287 10.6624 9.54121 10.1327 9.92662 9.73563Z" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>\n' +
                '</svg>\n',
            text: t('chat.tooltips.edit'),
            event: 'editTransaction',
        }
    );
}

// Add dispute option if available (only in conversation page)
if (page === 'show' && props.canOpenDispute) {
    items.push(
        {
            icon: '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">\n' +
                '<path d="M11 7.3335V11.9168" stroke="#FF395D" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>\n' +
                '<path d="M10.9961 14.6665H11.0043" stroke="#FF395D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>\n' +
                '<path d="M10.9987 20.1668C16.0404 20.1668 20.1654 16.0418 20.1654 11.0002C20.1654 5.9585 16.0404 1.8335 10.9987 1.8335C5.95703 1.8335 1.83203 5.9585 1.83203 11.0002C1.83203 16.0418 5.95703 20.1668 10.9987 20.1668Z" stroke="#FF395D" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>\n' +
                '</svg>\n',
            text: t('dispute.openDispute'),
            event: 'openDispute',
        }
    );
}

// Add close transaction option if available
if (props.canCloseTransaction) {
    items.push(
        {
            icon: '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">\n' +
                '<mask id="mask0_3271_76447" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="22" height="22">\n' +
                '<path fill-rule="evenodd" clip-rule="evenodd" d="M13.6796 8.3083C13.9481 8.57678 13.9481 9.01208 13.6796 9.28057L9.28692 13.6732C9.01843 13.9417 8.58313 13.9417 8.31465 13.6732C8.04616 13.4047 8.04616 12.9694 8.31465 12.701L12.7073 8.3083C12.9758 8.03981 13.4111 8.03981 13.6796 8.3083Z" fill="#717375"/>\n' +
                '<path fill-rule="evenodd" clip-rule="evenodd" d="M8.31465 8.3083C8.58313 8.03981 9.01843 8.03981 9.28692 8.3083L13.6869 12.7083C13.9554 12.9768 13.9554 13.4121 13.6869 13.6806C13.4184 13.9491 12.9831 13.9491 12.7146 13.6806L8.31465 9.28057C8.04616 9.01208 8.04616 8.57678 8.31465 8.3083Z" fill="#717375"/>\n' +
                '<path fill-rule="evenodd" clip-rule="evenodd" d="M3.88838 3.88985C5.41718 2.36105 7.78111 1.8335 10.9987 1.8335C14.2163 1.8335 16.5802 2.36105 18.109 3.88985C19.6378 5.41865 20.1654 7.78257 20.1654 11.0002C20.1654 14.2178 19.6378 16.5817 18.109 18.1105C16.5802 19.6393 14.2163 20.1668 10.9987 20.1668C7.78111 20.1668 5.41718 19.6393 3.88838 18.1105C2.35959 16.5817 1.83203 14.2178 1.83203 11.0002C1.83203 7.78257 2.35959 5.41865 3.88838 3.88985ZM4.86066 4.86212C3.7396 5.98318 3.20703 7.85884 3.20703 11.0002C3.20703 14.1415 3.7396 16.0171 4.86066 17.1382C5.98172 18.2593 7.85737 18.7918 10.9987 18.7918C14.14 18.7918 16.0157 18.2593 17.1367 17.1382C18.2578 16.0171 18.7904 14.1415 18.7904 11.0002C18.7904 7.85884 18.2578 5.98318 17.1367 4.86212C16.0157 3.74106 14.14 3.2085 10.9987 3.2085C7.85737 3.2085 5.98172 3.74106 4.86066 4.86212Z" fill="#717375"/>\n' +
                '</mask>\n' +
                '<g mask="url(#mask0_3271_76447)">\n' +
                '<rect width="22" height="22" fill="#FF395D"/>\n' +
                '</g>\n' +
                '</svg>\n',
            text: t('chat.tooltips.close'),
            event: 'closeTransaction',
        }
    );
}

</script>

<template>
    <Transition name="fade">
        <div v-if="show"
            :class="`absolute ${page === 'index' ? 'right-[64px]' : 'top-[80px] right-[50px]'} z-[99] w-[250px] rounded-[20px] border border-[#7070701a] p-2.5 flex flex-col bg-[#7878780D] dark:bg-[#78787800] backdrop-blur-md`">
            <div v-for="(item, index) in items" :key="index"
                 @click.prevent="emit(item.event)"
                 :class="`w-full flex items-center cursor-pointer gap-2.5 py-3.5 ${index === items.length-1 ? '' : 'border-b border-solid border-[#FFFFFF1A]'}`">
                <span class="flex items-center justify-center" v-html="item.icon"></span>
                <span :class="`font-medium text-[14px] ${
                    index === items.length-1 ? 'text-ex-error dark:text-dark-ex-error' : 
                    item.event === 'openDispute' ? 'text-ex-error dark:text-dark-ex-error' : 
                    'text-white'
                }`">{{ item.text }}</span>
            </div>
        </div>
    </Transition>
</template>

<style scoped>
/* Fade animation */
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.5s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
