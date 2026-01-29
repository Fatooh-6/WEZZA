<x-app-layout>
    <div class="bg-white border-b border-gray-100">
        <div class="container-custom py-6">
            <h1 class="heading-2">Categories</h1>
        </div>
    </div>

    <section class="section">
        <div class="container-custom grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <div class="card">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <h2 class="heading-4">All Categories</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Parent</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Products</th>
                                    <th class="px-6 py-3"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($categories as $category)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-3 font-medium text-gray-900">{{ $category->name }}</td>
                                        <td class="px-6 py-3 text-gray-700">{{ $category->parent?->name ?? '—' }}</td>
                                        <td class="px-6 py-3">{{ $category->products_count }}</td>
                                        <td class="px-6 py-3 text-right">
                                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-primary-600 hover:underline text-sm">Edit</a>
                                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Delete this category?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="ml-3 text-red-600 hover:underline text-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-10 text-center text-gray-500">No categories</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-6 border-t border-gray-100">{{ $categories->links() }}</div>
                </div>
            </div>

            <div>
                <div class="card p-6">
                    <h2 class="heading-4 mb-4">Create Category</h2>
                    <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <x-form.input name="name" label="Name" :value="old('name')" required />
                        <div>
                            <label class="form-label" for="parent_id">Parent (optional)</label>
                            <select id="parent_id" name="parent_id" class="mt-1 block w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
                                <option value="">— None —</option>
                                @foreach($parents as $parent)
                                    <option value="{{ $parent->id }}" {{ (string)old('parent_id') === (string)$parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex justify-end">
                            <button class="btn-primary" type="submit">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
