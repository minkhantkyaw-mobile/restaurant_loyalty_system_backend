import AdminLayout from '@/Layouts/AdminLayout';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { Head, router, useForm } from '@inertiajs/react';

export default function Index({ tables }) {
    const form = useForm({
        name: '',
        capacity: 4,
    });

    const submit = (e) => {
        e.preventDefault();
        form.post(route('admin.tables.store'), {
            onSuccess: () => form.reset(),
        });
    };

    return (
        <AdminLayout title="Tables">
            <Head title="Tables" />
            <div className="grid gap-6 xl:grid-cols-3">
                <section className="xl:col-span-2 rounded-2xl bg-white p-5 shadow-sm">
                    <h2 className="text-lg font-semibold">Restaurant tables</h2>
                    <div className="mt-4 grid gap-3 sm:grid-cols-2">
                        {tables.map((table) => (
                            <div key={table.id} className="rounded-xl border border-slate-200 p-4">
                                <div className="flex items-start justify-between">
                                    <div>
                                        <div className="font-semibold">{table.name}</div>
                                        <div className="text-sm text-slate-500">Capacity {table.capacity}</div>
                                    </div>
                                    <span
                                        className={`rounded-full px-2 py-1 text-xs ${
                                            table.status === 'occupied'
                                                ? 'bg-amber-100 text-amber-800'
                                                : 'bg-emerald-100 text-emerald-800'
                                        }`}
                                    >
                                        {table.status}
                                    </span>
                                </div>
                                {table.active_checkin?.user && (
                                    <div className="mt-3 rounded-lg bg-slate-50 p-2 text-xs text-slate-600">
                                        Checked in: {table.active_checkin.user.name} ({table.active_checkin.user.member_code})
                                    </div>
                                )}
                                <button
                                    type="button"
                                    className="mt-3 text-sm text-rose-600"
                                    onClick={() => {
                                        if (confirm('Delete table?')) {
                                            router.delete(route('admin.tables.destroy', table.id));
                                        }
                                    }}
                                >
                                    Delete
                                </button>
                            </div>
                        ))}
                    </div>
                </section>
                <section className="rounded-2xl bg-white p-5 shadow-sm">
                    <h2 className="text-lg font-semibold">Add table</h2>
                    <form onSubmit={submit} className="mt-4 space-y-3">
                        <div>
                            <InputLabel value="Name" />
                            <TextInput className="mt-1 w-full" value={form.data.name} onChange={(e) => form.setData('name', e.target.value)} />
                            <InputError message={form.errors.name} />
                        </div>
                        <div>
                            <InputLabel value="Capacity" />
                            <TextInput type="number" className="mt-1 w-full" value={form.data.capacity} onChange={(e) => form.setData('capacity', e.target.value)} />
                        </div>
                        <PrimaryButton disabled={form.processing}>Create</PrimaryButton>
                    </form>
                </section>
            </div>
        </AdminLayout>
    );
}
