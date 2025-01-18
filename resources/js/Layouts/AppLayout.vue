<script setup>
import { ref, provide } from 'vue';
import Icon from '@/Components/Icon.vue';

const isCollapsed = ref(false);
provide('isCollapsed', isCollapsed);

const toggleCollapse = () => {
    isCollapsed.value = !isCollapsed.value;
};
</script>

<template>
    <div class="min-h-screen bg-ex-black3">
        <aside :class="[
            'fixed left-0 top-0 h-full bg-ex-black3 border-r border-ex-black2 transition-all duration-300',
            isCollapsed ? 'w-[100px]' : 'w-[280px]'
        ]">
            <div class="flex flex-col h-full p-6">
                <div class="flex items-center space-x-3 mb-12">
                    <img src="/logo.svg" alt="Logo" class="w-10 h-10" />
                    <span v-if="!isCollapsed" class="text-ex-white text-xl font-semibold">SafePocket</span>
                </div>

                <nav class="flex-1">
                    <ul class="space-y-4">
                        <li>
                            <a href="#" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white group">
                                <Icon name="Component" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">Home</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white group">
                                <Icon name="Wallet-3" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">Wallet</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white group">
                                <Icon name="Swap" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">Transaction</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white group">
                                <Icon name="Chat-3" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">Chat</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white group">
                                <Icon name="Setting-3" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">Settings</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white group">
                                <Icon name="judge" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">User Agreement</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white group">
                                <Icon name="security" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">Privacy and Policy</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white group">
                                <Icon name="Profile-3" size="2xl" />
                                <span v-if="!isCollapsed" class="ml-3">Profile</span>
                            </a>
                        </li>
                    </ul>
                </nav>

                <button @click="toggleCollapse" class="flex items-center px-4 py-3 rounded-xl hover:bg-ex-black2 text-ex-gray0 hover:text-ex-white mt-auto">
                    <Icon name="Arrow---Left" size="2xl" :class="{ 'rotate-180': isCollapsed }" />
                    <span v-if="!isCollapsed" class="ml-3">Collapse</span>
                </button>
            </div>
        </aside>

        <main :class="[
            'transition-all duration-300',
            isCollapsed ? 'ml-[100px]' : 'ml-[280px]'
        ]">
            <slot></slot>
        </main>
    </div>
</template>
