import AdminLayout from '@/Layouts/AdminLayout';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { Head, router, useForm } from '@inertiajs/react';

export default function Index({ banners }) {
    const form = useForm({
        title: '',
        link_type: 'home',
        sort_order: 0,
        image: null,
        is_active: true,
    });

    const submit = (e) => {
        e.preventDefault();
        form.post(route('admin.banners.store'), {
            forceFormData: true,
            onSuccess: () => form.reset('title', 'image'),
        });
    };

    return (
        <AdminLayout title="Banners">
            <Head title="Banners" />
            <div className="grid gap-6 xl:grid-cols-3">
                <section className="xl:col-span-2 rounded-2xl bg-white p-5 shadow-sm">
                    <h2 className="text-lg font-semibold">Active banners</h2>
                    <ul className="mt-4 divide-y">
                        {banners.map((banner) => (
                            <li key={banner.id} className="flex items-center justify-between py-3 text-sm">
                                <div>
                                    <div className="font-medium">{banner.title}</div>
                                    <div className="text-slate-500">
                                        {banner.link_type || '—'} · sort {banner.sort_order} · {banner.is_active ? 'Active' : 'Inactive'}
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    className="text-rose-600"
                                    onClick={() => {
                                        if (confirm('Delete banner?')) {
                                            router.delete(route('admin.banners.destroy', banner.id));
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
                    <h2 className="text-lg font-semibold">Add banner</h2>
                    <form onSubmit={submit} className="mt-4 space-y-3">
                        <div>
                            <InputLabel value="Title" />
                            <TextInput className="mt-1 w-full" value={form.data.title} onChange={(e) => form.setData('title', e.target.value)} />
                            <InputError message={form.errors.title} />
                        </div>
                        <div>
                            <InputLabel value="Link type" />
                            <TextInput className="mt-1 w-full" value={form.data.link_type} onChange={(e) => form.setData('link_type', e.target.value)} />
                        </div>
                        <div>
                            <InputLabel value="Sort order" />
                            <TextInput type="number" className="mt-1 w-full" value={form.data.sort_order} onChange={(e) => form.setData('sort_order', e.target.value)} />
                        </div>
                        <div>
                            <InputLabel value="Image" />
                            <input type="file" className="mt-1 w-full text-sm" onChange={(e) => form.setData('image', e.target.files[0])} />
                        </div>
                        <PrimaryButton disabled={form.processing}>Create</PrimaryButton>
                    </form>
                </section>
            </div>
        </AdminLayout>
    );
}
