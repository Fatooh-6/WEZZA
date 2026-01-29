<x-app-layout>
    <div class="bg-white border-b border-gray-100">
        <div class="container-custom py-6">
            <div class="flex items-center justify-between">
                <h1 class="heading-2">Edit Category</h1>
                <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Back</a>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="container-custom max-w-xl">
            <div class="card p-6">
                <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <x-form.input name="name" label="Name" :value="old('name', $category->name)" required />
                    <div>
                        <label class="form-label" for="parent_id">Parent (optional)</label>
                        <select id="parent_id" name="parent_id" class="mt-1 block w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
                            <option value="">— None —</option>
                            @foreach($parents as $parent)
                                <option value="{{ $parent->id }}" {{ (string)old('parent_id', $category->parent_id) === (string)$parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Cancel</a>
                        <button class="btn-primary" type="submit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
