import AdminLayout from '@/Layouts/AdminLayout';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { Head, router, useForm } from '@inertiajs/react';

export default function Items({ items, categories, filters }) {
    const form = useForm({
        category_id: filters.category_id || categories[0]?.id || '',
        name: '',
        description: '',
        price: '',
        image: null,
        is_top_sale: false,
        is_active: true,
        sort_order: 0,
    });

    const submit = (e) => {
        e.preventDefault();
        form.post(route('admin.menu-items.store'), {
            forceFormData: true,
            onSuccess: () => form.reset('name', 'description', 'price', 'image'),
        });
    };

    return (
        <AdminLayout title="Menu Items">
            <Head title="Menu Items" />
            <div className="mb-4">
                <select
                    className="rounded-lg border-slate-300 text-sm"
                    value={filters.category_id || ''}
                    onChange={(e) =>
                        router.get(route('admin.menu-items.index'), {
                            category_id: e.target.value || undefined,
                        })
                    }
                >
                    <option value="">All categories</option>
                    {categories.map((category) => (
                        <option key={category.id} value={category.id}>
                            {category.name}
                        </option>
                    ))}
                </select>
            </div>

            <div className="grid gap-6 xl:grid-cols-3">
                <section className="xl:col-span-2 rounded-2xl bg-white p-5 shadow-sm">
                    <h2 className="text-lg font-semibold">Items</h2>
                    <div className="mt-4 overflow-x-auto">
                        <table className="min-w-full text-left text-sm">
                            <thead className="border-b text-slate-500">
                                <tr>
                                    <th className="py-2 pr-3">Name</th>
                                    <th className="py-2 pr-3">Category</th>
                                    <th className="py-2 pr-3">Price</th>
                                    <th className="py-2 pr-3">Flags</th>
                                    <th className="py-2">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                {items.data.map((item) => (
                                    <tr key={item.id} className="border-b border-slate-100">
                                        <td className="py-3 pr-3 font-medium">{item.name}</td>
                                        <td className="py-3 pr-3">{item.category?.name}</td>
                                        <td className="py-3 pr-3">{Number(item.price).toLocaleString()}</td>
                                        <td className="py-3 pr-3">
                                            {item.is_top_sale ? 'Top · ' : ''}
                                            {item.is_active ? 'Active' : 'Inactive'}
                                        </td>
                                        <td className="py-3">
                                            <button
                                                type="button"
                                                className="text-rose-600"
                                                onClick={() => {
                                                    if (confirm('Delete item?')) {
                                                        router.delete(route('admin.menu-items.destroy', item.id));
                                                    }
                                                }}
                                            >
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </section>

                <section className="rounded-2xl bg-white p-5 shadow-sm">
                    <h2 className="text-lg font-semibold">Add item</h2>
                    <form onSubmit={submit} className="mt-4 space-y-3">
                        <div>
                            <InputLabel value="Category" />
                            <select
                                className="mt-1 w-full rounded-md border-slate-300"
                                value={form.data.category_id}
                                onChange={(e) => form.setData('category_id', e.target.value)}
                            >
                                {categories.map((category) => (
                                    <option key={category.id} value={category.id}>
                                        {category.name}
                                    </option>
                                ))}
                            </select>
                            <InputError message={form.errors.category_id} />
                        </div>
                        <div>
                            <InputLabel value="Name" />
                            <TextInput className="mt-1 w-full" value={form.data.name} onChange={(e) => form.setData('name', e.target.value)} />
                            <InputError message={form.errors.name} />
                        </div>
                        <div>
                            <InputLabel value="Description" />
                            <textarea
                                className="mt-1 w-full rounded-md border-slate-300"
                                value={form.data.description}
                                onChange={(e) => form.setData('description', e.target.value)}
                            />
                        </div>
                        <div>
                            <InputLabel value="Price" />
                            <TextInput type="number" step="0.01" className="mt-1 w-full" value={form.data.price} onChange={(e) => form.setData('price', e.target.value)} />
                            <InputError message={form.errors.price} />
                        </div>
                        <div>
                            <InputLabel value="Image" />
                            <input type="file" className="mt-1 w-full text-sm" onChange={(e) => form.setData('image', e.target.files[0])} />
                            <InputError message={form.errors.image} />
                        </div>
                        <label className="flex items-center gap-2 text-sm">
                            <input type="checkbox" checked={form.data.is_top_sale} onChange={(e) => form.setData('is_top_sale', e.target.checked)} />
                            Top sale
                        </label>
                        <PrimaryButton disabled={form.processing}>Create</PrimaryButton>
                    </form>
                </section>
            </div>
        </AdminLayout>
    );
}
