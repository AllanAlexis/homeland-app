<template>
    <div v-if="show" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">
                    {{ mode === 'create' ? 'Agregar Producto' : 'Editar Producto' }}
                </h2>
            </div>

            <!-- Form -->
            <form @submit.prevent="submitForm" class="p-6 space-y-6">
                <!-- Product Code -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Código de Producto *
                    </label>
                    <input
                        v-model="form.product_code"
                        type="text"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        :class="{ 'border-red-500': errors.product_code }"
                        @blur="validateProductCode"
                    />
                    <p v-if="errors.product_code" class="text-red-500 text-sm mt-1">{{ errors.product_code }}</p>
                </div>

                <!-- Product Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nombre de Producto *
                    </label>
                    <input
                        v-model="form.name"
                        type="text"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        :class="{ 'border-red-500': errors.name }"
                        @blur="validateName"
                    />
                    <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name }}</p>
                </div>

                <!-- Quantity and Price -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Cantidad *
                        </label>
                        <input
                            v-model.number="form.quantity"
                            type="number"
                            min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            :class="{ 'border-red-500': errors.quantity }"
                        />
                        <p v-if="errors.quantity" class="text-red-500 text-sm mt-1">{{ errors.quantity }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Precio *
                        </label>
                        <input
                            v-model.number="form.price"
                            type="number"
                            step="0.01"
                            min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            :class="{ 'border-red-500': errors.price }"
                        />
                        <p v-if="errors.price" class="text-red-500 text-sm mt-1">{{ errors.price }}</p>
                    </div>
                </div>

                <!-- Photo -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Fotografía
                    </label>
                    <input
                        type="file"
                        @change="handleFileUpload"
                        accept=".jpeg,.jpg,.png,.gif"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        :class="{ 'border-red-500': errors.photo }"
                    />
                    <p v-if="errors.photo" class="text-red-500 text-sm mt-1">{{ errors.photo }}</p>
                    <p class="text-gray-500 text-sm mt-1">Formatos permitidos: JPEG, JPG, PNG, GIF (Máx. 1.5MB)</p>
                    
                    <!-- Preview -->
                    <div v-if="photoPreview" class="mt-2">
                        <img :src="photoPreview" class="h-32 w-32 object-cover rounded border" />
                    </div>
                    <div v-else-if="form.photo && mode === 'edit'" class="mt-2">
                        <img :src="`/storage/${form.photo}`" class="h-32 w-32 object-cover rounded border" />
                    </div>
                </div>

                <!-- Dates -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Fecha de Ingreso *
                        </label>
                        <input
                            v-model="form.entry_date"
                            type="text"
                            placeholder="DD/MM/YYYY"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            :class="{ 'border-red-500': errors.entry_date }"
                            @blur="validateDates"
                        />
                        <p v-if="errors.entry_date" class="text-red-500 text-sm mt-1">{{ errors.entry_date }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Fecha de Vencimiento *
                        </label>
                        <input
                            v-model="form.expiration_date"
                            type="text"
                            placeholder="DD/MM/YYYY"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            :class="{ 'border-red-500': errors.expiration_date }"
                            @blur="validateDates"
                        />
                        <p v-if="errors.expiration_date" class="text-red-500 text-sm mt-1">{{ errors.expiration_date }}</p>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-3 pt-4">
                    <button
                        type="button"
                        @click="$emit('close')"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition-colors"
                    >
                        Cancelar
                    </button>
                    <button
                        type="submit"
                        :disabled="loading"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md transition-colors disabled:opacity-50"
                    >
                        {{ loading ? 'Guardando...' : (mode === 'create' ? 'Crear Producto' : 'Guardar Cambios') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script>
import axios from 'axios'

export default {
    props: {
        show: Boolean,
        product: Object,
        mode: String
    },
    emits: ['close', 'saved'],
    data() {
        return {
            form: {
                product_code: '',
                name: '',
                quantity: 0,
                photo: null,
                price: 0,
                entry_date: '',
                expiration_date: ''
            },
            errors: {},
            loading: false,
            photoPreview: null
        }
    },
    watch: {
        show(newVal) {
            if (newVal && this.mode === 'edit' && this.product) {
                this.form = {
                    product_code: this.product.product_code,
                    name: this.product.name,
                    quantity: this.product.quantity,
                    photo: null,
                    price: this.product.price,
                    entry_date: this.formatDateForInput(this.product.entry_date),
                    expiration_date: this.formatDateForInput(this.product.expiration_date)
                }
                this.photoPreview = null
            } else if (newVal && this.mode === 'create') {
                this.resetForm()
            }
        }
    },
    methods: {
        async validateProductCode() {
            if (!this.form.product_code) {
                this.errors.product_code = 'El código de producto es requerido'
                return
            }

            if (!/^[a-zA-Z0-9]+$/.test(this.form.product_code)) {
                this.errors.product_code = 'Solo se permiten letras y números, sin caracteres especiales'
                return
            }

            try {
                const response = await axios.post('/check-product-code', {
                    product_code: this.form.product_code,
                    exclude_id: this.mode === 'edit' && this.product ? this.product.id : null
                })

                if (response.data.exists) {
                    this.errors.product_code = 'Este código de producto ya existe'
                } else {
                    delete this.errors.product_code
                }
            } catch (error) {
                console.error('Error checking product code:', error)
            }
        },
        validateName() {
            if (!this.form.name) {
                this.errors.name = 'El nombre del producto es requerido'
                return
            }

            if (!/^[a-zA-Z0-9\s]+$/.test(this.form.name)) {
                this.errors.name = 'Solo se permiten letras, números y espacios'
                return
            }

            delete this.errors.name
        },
        validatePhoto(file) {
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif']
            const maxSize = 1.5 * 1024 * 1024 // 1.5MB

            if (!allowedTypes.includes(file.type)) {
                this.errors.photo = 'Formato de archivo no permitido. Use JPEG, JPG, PNG o GIF'
                return false
            }

            if (file.size > maxSize) {
                this.errors.photo = 'El archivo es demasiado grande. Máximo 1.5MB'
                return false
            }

            delete this.errors.photo
            return true
        },
        validateDate(date, field) {
            if (!date) {
                this.errors[field] = 'La fecha es requerida'
                return false
            }

            if (!/^\d{2}\/\d{2}\/\d{4}$/.test(date)) {
                this.errors[field] = 'Formato de fecha inválido. Use DD/MM/YYYY'
                return false
            }

            const [day, month, year] = date.split('/').map(Number)
            const dateObj = new Date(year, month - 1, day)

            if (dateObj.getDate() !== day || dateObj.getMonth() !== month - 1 || dateObj.getFullYear() !== year) {
                this.errors[field] = 'Fecha inválida'
                return false
            }

            delete this.errors[field]
            return true
        },
        validateDates() {
            const entryValid = this.validateDate(this.form.entry_date, 'entry_date')
            const expValid = this.validateDate(this.form.expiration_date, 'expiration_date')

            if (!entryValid || !expValid) return

            const [entryDay, entryMonth, entryYear] = this.form.entry_date.split('/').map(Number)
            const [expDay, expMonth, expYear] = this.form.expiration_date.split('/').map(Number)

            const entryDate = new Date(entryYear, entryMonth - 1, entryDay)
            const expDate = new Date(expYear, expMonth - 1, expDay)

            if (expDate < entryDate) {
                this.errors.expiration_date = 'La fecha de vencimiento no puede ser menor a la fecha de ingreso'
                return false
            }

            delete this.errors.expiration_date
            return true
        },
        handleFileUpload(event) {
            const file = event.target.files[0]
            if (file) {
                if (this.validatePhoto(file)) {
                    this.form.photo = file
                    
                    // Crear preview
                    const reader = new FileReader()
                    reader.onload = (e) => {
                        this.photoPreview = e.target.result
                    }
                    reader.readAsDataURL(file)
                } else {
                    this.form.photo = null
                    this.photoPreview = null
                    event.target.value = ''
                }
            }
        },
        resetForm() {
            this.form = {
                product_code: '',
                name: '',
                quantity: 0,
                photo: null,
                price: 0,
                entry_date: '',
                expiration_date: ''
            }
            this.errors = {}
            this.photoPreview = null
        },
        async submitForm() {
            // Validaciones
            await this.validateProductCode()
            this.validateName()
            this.validateDates()

            // Validar campos requeridos
            if (!this.form.product_code || !this.form.name || !this.form.quantity || !this.form.price || !this.form.entry_date || !this.form.expiration_date) {
                alert('Por favor complete todos los campos requeridos')
                return
            }

            // Si hay errores, no enviar
            if (Object.keys(this.errors).length > 0) {
                alert('Por favor corrija los errores en el formulario')
                return
            }

            this.loading = true

            try {
                const formData = new FormData()
                formData.append('product_code', this.form.product_code)
                formData.append('name', this.form.name)
                formData.append('quantity', this.form.quantity.toString())
                formData.append('price', this.form.price.toString())
                formData.append('entry_date', this.form.entry_date)
                formData.append('expiration_date', this.form.expiration_date)

                if (this.form.photo) {
                    formData.append('photo', this.form.photo)
                }

                if (this.mode === 'create') {
                    await axios.post('/products', formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                    })
                } else if (this.mode === 'edit' && this.product) {
                    await axios.post(`/products/${this.product.id}`, formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                    })
                }

                this.$emit('saved')
                this.resetForm()
            } catch (error) {
                console.error('Error saving product:', error)
                if (error.response?.data?.errors) {
                    const serverErrors = error.response.data.errors
                    Object.keys(serverErrors).forEach(key => {
                        this.errors[key] = serverErrors[key][0]
                    })
                } else {
                    alert('Error al guardar el producto')
                }
            } finally {
                this.loading = false
            }
        },
        formatDateForInput(dateString) {
            const date = new Date(dateString)
            const day = date.getDate().toString().padStart(2, '0')
            const month = (date.getMonth() + 1).toString().padStart(2, '0')
            const year = date.getFullYear()
            return `${day}/${month}/${year}`
        }
    }
}
</script>