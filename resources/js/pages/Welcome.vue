<template>
    <Layout>
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Catálogo de Productos</h1>
                <button @click="openCreateModal"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                    Agregar Producto
                </button>
            </div>

            <!-- Product Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Código
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nombre
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Cantidad
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Precio
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100"
                                    @click="sortByEntryDate">
                                    <div class="flex items-center">
                                        Fecha de Ingreso
                                        <span class="ml-1">
                                            {{ sortOrder === 'asc' ? '↑' : '↓' }}
                                        </span>
                                    </div>
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Fecha Vencimiento
                                </th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="product in products.data" :key="product.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ product.product_code }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ product.name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ product.quantity }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    ${{ Number(product.price).toLocaleString() }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ formatDate(product.entry_date) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ formatDate(product.expiration_date) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                    <button @click="openEditModal(product)"
                                        class="text-indigo-600 hover:text-indigo-900">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button @click="openDeleteModal(product)" class="text-red-600 hover:text-red-900">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Mostrando {{ products.from }} a {{ products.to }} de {{ products.total }} resultados
                        </div>
                        <div class="flex space-x-2">
                            <button @click="changePage(products.current_page - 1)" :disabled="!products.prev_page_url"
                                class="px-3 py-1 rounded border border-gray-300 text-sm font-medium disabled:opacity-50 disabled:cursor-not-allowed">
                                Anterior
                            </button>
                            <button @click="changePage(products.current_page + 1)" :disabled="!products.next_page_url"
                                class="px-3 py-1 rounded border border-gray-300 text-sm font-medium disabled:opacity-50 disabled:cursor-not-allowed">
                                Siguiente
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Modal -->
            <ProductModal :show="showProductModal" :product="editingProduct" :mode="modalMode" @close="closeModal"
                @saved="handleProductSaved" />

            <!-- Delete Confirmation Modal -->
            <DeleteModal :show="showDeleteModal" :product="deletingProduct" @close="closeDeleteModal"
                @confirmed="confirmDelete" />
        </div>
    </Layout>
</template>

<script>
import Layout from '../Shared/Layout.vue'
import ProductModal from '../Components/ProductModal.vue'
import DeleteModal from '../Components/DeleteModal.vue'
import axios from 'axios'

export default {
    components: {
        Layout,
        ProductModal,
        DeleteModal
    },
    data() {
        return {
            products: {
                data: [],
                current_page: 1,
                from: 0,
                to: 0,
                total: 0,
                prev_page_url: null,
                next_page_url: null
            },
            showProductModal: false,
            showDeleteModal: false,
            modalMode: 'create',
            editingProduct: null,
            deletingProduct: null,
            sortOrder: 'desc',
            currentPage: 1
        }
    },
    mounted() {
        this.fetchProducts()
    },
    watch: {
        sortOrder() {
            this.fetchProducts()
        },
        currentPage() {
            this.fetchProducts()
        }
    },
    methods: {
        async fetchProducts() {
            try {
                const response = await axios.get(`/products?page=${this.currentPage}&sort_by=entry_date&sort_order=${this.sortOrder}`)
                this.products = response.data
            } catch (error) {
                console.error('Error fetching products:', error)
                alert('Error al cargar los productos')
            }
        },
        sortByEntryDate() {
            this.sortOrder = this.sortOrder === 'asc' ? 'desc' : 'asc'
        },
        changePage(page) {
            this.currentPage = page
        },
        openCreateModal() {
            this.modalMode = 'create'
            this.editingProduct = null
            this.showProductModal = true
        },
        openEditModal(product) {
            this.modalMode = 'edit'
            this.editingProduct = { ...product }
            this.showProductModal = true
        },
        openDeleteModal(product) {
            this.deletingProduct = product
            this.showDeleteModal = true
        },
        closeModal() {
            this.showProductModal = false
            this.editingProduct = null
        },
        closeDeleteModal() {
            this.showDeleteModal = false
            this.deletingProduct = null
        },
        handleProductSaved() {
            this.closeModal()
            this.fetchProducts()
        },
        async confirmDelete() {
            if (!this.deletingProduct) return

            try {
                await axios.delete(`/products/${this.deletingProduct.id}`)
                this.closeDeleteModal()
                this.fetchProducts()
                alert('Producto eliminado correctamente')
            } catch (error) {
                console.error('Error deleting product:', error)
                alert('Error al eliminar el producto')
            }
        },
        formatDate(dateString) {
            const date = new Date(dateString)
            return date.toLocaleDateString('es-ES')
        }
    }
}
</script>