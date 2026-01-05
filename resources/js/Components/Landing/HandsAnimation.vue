<script setup>
    // This component just renders the hands. 
    // The movement is controlled by the Parent (Landing.vue) timeline.
    </script>
    
    <template>
        <div class="hands-layer pointer-events-none fixed inset-0 z-[50] overflow-hidden">
            <img 
                src="/images/landing/left-hand.webp" 
                alt="Left Hand"
                width="749" height="587"
                class="left-hand absolute w-[30%] min-w-[200px] top-[40%] -left-[50%]" 
                style="transform: translateY(-50%) rotate(-30deg);"
            />
    
            <img 
                src="/images/landing/right-hand.webp" 
                alt="Right Hand"
                width="700" height="550"
                class="right-hand absolute w-[30%] min-w-[200px] top-[40%] -right-[50%]" 
                style="transform: translateY(-50%) rotate(30deg);"
            />
        </div>
    </template>
    
    <style scoped>
    /* No internal styles needed, GSAP handles movement */
    </style>