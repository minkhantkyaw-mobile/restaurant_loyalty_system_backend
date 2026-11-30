import AdminLayout from '@/Layouts/AdminLayout';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { Head, router, useForm } from '@inertiajs/react';

export default function Index({ rewards }) {
    const form = useForm({
        title: '',
        description: '',
        points_cost: '',
        stock: 100,
        image: null,
        is_active: true,
    });

    const submit = (e) => {
        e.preventDefault();
        form.post(route('admin.rewards.store'), {
            forceFormData: true,
            onSuccess: () => form.reset('title', 'description', 'points_cost', 'image'),
        });
    };

    return (
        <AdminLayout title="Rewards">
            <Head title="Rewards" />
            <div className="grid gap-6 xl:grid-cols-3">
                <section className="xl:col-span-2 rounded-2xl bg-white p-5 shadow-sm">
                    <h2 className="text-lg font-semibold">Reward catalog</h2>
                    <ul className="mt-4 divide-y">
                        {rewards.data.map((reward) => (
                            <li key={reward.id} className="flex items-center justify-between py-3 text-sm">
                                <div>
                                    <div className="font-medium">{reward.title}</div>
                                    <div className="text-slate-500">
                                        {reward.points_cost} pts · stock {reward.stock} · {reward.is_active ? 'Active' : 'Inactive'}
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    className="text-rose-600"
                                    onClick={() => {
                                        if (confirm('Delete reward?')) {
                                            router.delete(route('admin.rewards.destroy', reward.id));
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
                    <h2 className="text-lg font-semibold">Add reward</h2>
                    <form onSubmit={submit} className="mt-4 space-y-3">
                        <div>
                            <InputLabel value="Title" />
                            <TextInput className="mt-1 w-full" value={form.data.title} onChange={(e) => form.setData('title', e.target.value)} />
                            <InputError message={form.errors.title} />
                        </div>
                        <div>
                            <InputLabel value="Description" />
                            <textarea className="mt-1 w-full rounded-md border-slate-300" value={form.data.description} onChange={(e) => form.setData('description', e.target.value)} />
                        </div>
                        <div>
                            <InputLabel value="Points cost" />
                            <TextInput type="number" className="mt-1 w-full" value={form.data.points_cost} onChange={(e) => form.setData('points_cost', e.target.value)} />
                            <InputError message={form.errors.points_cost} />
                        </div>
                        <div>
                            <InputLabel value="Stock (-1 = unlimited)" />
                            <TextInput type="number" className="mt-1 w-full" value={form.data.stock} onChange={(e) => form.setData('stock', e.target.value)} />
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
