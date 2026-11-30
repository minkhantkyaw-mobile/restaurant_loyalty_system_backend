import AdminLayout from '@/Layouts/AdminLayout';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { Head, router, useForm } from '@inertiajs/react';

export default function Categories({ categories }) {
    const form = useForm({
        name: '',
        sort_order: 0,
        is_active: true,
    });

    const submit = (e) => {
        e.preventDefault();
        form.post(route('admin.categories.store'), {
            onSuccess: () => form.reset('name', 'sort_order'),
        });
    };

    return (
        <AdminLayout title="Categories">
            <Head title="Categories" />
            <div className="grid gap-6 lg:grid-cols-3">
                <section className="lg:col-span-2 rounded-2xl bg-white p-5 shadow-sm">
                    <h2 className="text-lg font-semibold">All categories</h2>
                    <ul className="mt-4 divide-y">
                        {categories.map((category) => (
                            <li key={category.id} className="flex items-center justify-between py-3 text-sm">
                                <div>
                                    <div className="font-medium">{category.name}</div>
                                    <div className="text-slate-500">
                                        Sort {category.sort_order} · {category.is_active ? 'Active' : 'Inactive'}
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    className="text-rose-600"
                                    onClick={() => {
                                        if (confirm('Delete category?')) {
                                            router.delete(route('admin.categories.destroy', category.id));
                                        }
                                    }}
                                >
                                    Delete
                                </button>
                            </li>
                        ))}
                    </ul>
                </section>
                <section className="rounded-2xl bg-white p-5 shadow-sm">
                    <h2 className="text-lg font-semibold">Add category</h2>
                    <form onSubmit={submit} className="mt-4 space-y-3">
                        <div>
                            <InputLabel value="Name" />
                            <TextInput className="mt-1 w-full" value={form.data.name} onChange={(e) => form.setData('name', e.target.value)} />
                            <InputError message={form.errors.name} />
                        </div>
                        <div>
                            <InputLabel value="Sort order" />
                            <TextInput type="number" className="mt-1 w-full" value={form.data.sort_order} onChange={(e) => form.setData('sort_order', e.target.value)} />
                        </div>
                        <PrimaryButton disabled={form.processing}>Create</PrimaryButton>
                    </form>
                </section>
            </div>
        </AdminLayout>
    );
}
