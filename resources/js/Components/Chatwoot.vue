<script setup>
import {onMounted, onUnmounted} from 'vue';

const loadChatwoot = () => {
    (function (d, t) {
        const BASE_URL = "https://chat.safepocket.eu";
        const g = d.createElement(t), s = d.getElementsByTagName(t)[0];
        g.src = BASE_URL + "/packs/js/sdk.js";
        g.async = true;
        s.parentNode.insertBefore(g, s);
        g.onload = function () {
            window.chatwootSDK.run({
                websiteToken: 'kKe3yREiXDrxRFpbdZYnJueS',
                baseUrl: BASE_URL
            })
        }
    })(document, "script");
};

const unloadChatwoot = () => {
    if (window.chatwootSDK) {
        window.chatwootSDK.toggleBubbleVisibility('hide');
    }
};

onMounted(() => {
    loadChatwoot();
});

onUnmounted(() => {
    unloadChatwoot();
});
</script>

<template>
</template>
