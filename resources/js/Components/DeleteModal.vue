<template>
    <div v-if="show" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg max-w-md w-full">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">
                    Confirmar Eliminación
                </h3>
                <p class="text-gray-600 mb-6">
                    ¿Está seguro de que desea eliminar el producto "<strong>{{ product?.name }}</strong>"? Esta acción
                    no se puede deshacer.
                </p>

                <div class="flex justify-end space-x-3">
                    <button @click="$emit('close')"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition-colors">
                        Cancelar
                    </button>
                    <button @click="$emit('confirmed')"
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-md transition-colors">
                        Eliminar
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        show: Boolean,
        product: Object
    },
    emits: ['close', 'confirmed']
}
</script>