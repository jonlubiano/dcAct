<script setup>
import { router } from '@inertiajs/vue3';

// Receive the products data passed from the ProductController
const props = defineProps({
    products: Array
});

// Function to handle deleting a product
const deleteProduct = (id) => {
    if (confirm('Are you sure you want to delete this product?')) {
        router.delete(`/products/${id}`, {
            onSuccess: () => alert('Product deleted successfully!')
        });
    }
};

// Helper function to style stock level badges
const getStockClass = (stock) => {
    if (!stock || stock <= 0) return 'bg-red-100 text-red-700';
    if (stock < 10) return 'bg-yellow-100 text-yellow-700';
    return 'bg-green-100 text-green-700';
};
</script>

<template>
    <div class="min-h-screen bg-gray-50 font-sans">
        <nav class="bg-white shadow-sm border-b">
            <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <span class="text-xl font-bold text-gray-900">GlowSkin</span>
                    <span class="text-sm text-gray-500">| Dashboard</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">Admin Panel</span>
                </div>
            </div>
        </nav>

        <main class="max-w-6xl mx-auto p-6 mt-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Product Inventory</h1>
                    <p class="text-sm text-gray-500 mt-1">Manage your skincare products, suppliers, and stock levels.</p>
                </div>
                
                <button 
                    @click="router.get('/products/create')"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-lg font-medium text-sm transition shadow-sm"
                >
                    + Add Product
                </button>
            </div>

            <div class="bg-white border border-gray-200 shadow-sm rounded-xl overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-semibold">
                        <tr>
                            <th class="py-4 px-6 border-b">Product Name</th>
                            <th class="py-4 px-6 border-b">Price</th>
                            <th class="py-4 px-6 border-b">Supplier</th>
                            <th class="py-4 px-6 border-b">Stock Level</th>
                            <th class="py-4 px-6 border-b text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm divide-y divide-gray-100">
                        <tr v-for="product in products" :key="product.id" class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 font-medium text-gray-900">
                                {{ product.name }}
                            </td>
                            
                            <td class="py-4 px-6 font-mono text-gray-700">
                                ₱{{ parseFloat(product.price).toFixed(2) }}
                            </td>
                            
                            <td class="py-4 px-6">
                                <div v-if="product.supplier" class="flex flex-col">
                                    <span class="text-gray-800">{{ product.supplier.name }}</span>
                                    <span class="text-xs text-gray-400">{{ product.supplier.contact_email }}</span>
                                </div>
                                <span v-else class="text-gray-400 italic">No Supplier</span>
                            </td>
                            
                            <td class="py-4 px-6">
                                <span 
                                    :class="getStockClass(product.inventory?.stock_level)"
                                    class="px-2.5 py-1 rounded-full text-xs font-semibold inline-block"
                                >
                                    {{ product.inventory ? product.inventory.stock_level : 0 }} units
                                </span>
                            </td>
                            
                            <td class="py-4 px-6 text-center text-sm font-medium">
                                <button 
                                    @click="router.get(`/products/${product.id}/edit`)"
                                    class="text-indigo-600 hover:text-indigo-900 mr-4"
                                >
                                    Edit
                                </button>
                                <button 
                                    @click="deleteProduct(product.id)"
                                    class="text-red-500 hover:text-red-700"
                                >
                                    Delete
                                </button>
                            </td>
                        </tr>
                        
                        <tr v-if="products.length === 0">
                            <td colspan="5" class="py-12 text-center text-gray-400">
                                <p class="text-base font-medium text-gray-500 mb-1">No products found</p>
                                <p class="text-sm">Click "Add Product" to populate your inventory.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</template>