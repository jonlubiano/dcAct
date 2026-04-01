<script setup>
import { useForm, router } from '@inertiajs/vue3';

// Receive the suppliers from the controller to fill the dropdown
defineProps({
    suppliers: Array
});

// Inertia form helper handling input state & errors
const form = useForm({
    name: '',
    price: '',
    supplier_id: '',
    stock_level: '',
});

// Submit the form to the ProductController@store
const submit = () => {
    form.post('/products', {
        onSuccess: () => {
            alert('Product created successfully!');
            form.reset();
        }
    });
};
</script>

<template>
    <div class="min-h-screen bg-gray-50 font-sans">
        <nav class="bg-white shadow-sm border-b">
            <div class="max-w-4xl mx-auto px-6 py-4 flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <span class="text-xl font-bold text-gray-900">GlowSkin</span>
                    <span class="text-sm text-gray-500">| Dashboard</span>
                </div>
                <button 
                    @click="router.get('/products')" 
                    class="text-sm text-gray-600 hover:text-gray-900 font-medium"
                >
                    &larr; Back to Inventory
                </button>
            </div>
        </nav>

        <main class="max-w-4xl mx-auto p-6 mt-6">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Add New Product</h1>
                <p class="text-sm text-gray-500 mt-1">Fill in the details to add a product and its initial inventory stock.</p>
            </div>

            <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-8">
                <form @submit.prevent="submit" class="space-y-6">
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
                        <input 
                            v-model="form.name" 
                            type="text" 
                            placeholder="e.g., Hydrating Moisturizer"
                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm text-sm"
                            :class="{'border-red-300': form.errors.name}"
                        />
                        <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Price (₱)</label>
                            <input 
                                v-model="form.price" 
                                type="number" 
                                step="0.01" 
                                placeholder="0.00"
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm text-sm"
                                :class="{'border-red-300': form.errors.price}"
                            />
                            <p v-if="form.errors.price" class="text-red-500 text-xs mt-1">{{ form.errors.price }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Initial Stock Level</label>
                            <input 
                                v-model="form.stock_level" 
                                type="number" 
                                placeholder="e.g., 50"
                                class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm text-sm"
                                :class="{'border-red-300': form.errors.stock_level}"
                            />
                            <p v-if="form.errors.stock_level" class="text-red-500 text-xs mt-1">{{ form.errors.stock_level }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Supplier</label>
                        <select 
                            v-model="form.supplier_id"
                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm text-sm"
                            :class="{'border-red-300': form.errors.supplier_id}"
                        >
                            <option value="" disabled>Select a supplier</option>
                            <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">
                                {{ supplier.name }}
                            </option>
                        </select>
                        <p v-if="form.errors.supplier_id" class="text-red-500 text-xs mt-1">{{ form.errors.supplier_id }}</p>
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-4 border-t">
                        <button 
                            type="button" 
                            @click="router.get('/products')"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition shadow-sm disabled:opacity-50"
                        >
                            {{ form.processing ? 'Saving...' : 'Save Product' }}
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</template>