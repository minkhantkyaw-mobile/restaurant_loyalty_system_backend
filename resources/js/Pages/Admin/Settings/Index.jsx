import AdminLayout from '@/Layouts/AdminLayout';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { Head, useForm } from '@inertiajs/react';

export default function Index({ settings }) {
    const form = useForm({
        points_per_currency: settings.points_per_currency,
        currency: settings.currency,
    });

    const submit = (e) => {
        e.preventDefault();
        form.put(route('admin.settings.update'));
    };

    return (
        <AdminLayout title="Settings">
            <Head title="Settings" />
            <section className="max-w-xl rounded-2xl bg-white p-5 shadow-sm">
                <h2 className="text-lg font-semibold">Point rules</h2>
                <p className="mt-1 text-sm text-slate-500">
                    Points awarded = floor(bill amount × points per currency)
                </p>
                <form onSubmit={submit} className="mt-4 space-y-3">
                    <div>
                        <InputLabel value="Points per currency unit" />
                        <TextInput
                            type="number"
                            step="0.01"
                            className="mt-1 w-full"
                            value={form.data.points_per_currency}
                            onChange={(e) => form.setData('points_per_currency', e.target.value)}
                        />
                        <InputError message={form.errors.points_per_currency} />
                    </div>
                    <div>
                        <InputLabel value="Currency label" />
                        <TextInput
                            className="mt-1 w-full"
                            value={form.data.currency}
                            onChange={(e) => form.setData('currency', e.target.value)}
                        />
                        <InputError message={form.errors.currency} />
                    </div>
                    <PrimaryButton disabled={form.processing}>Save settings</PrimaryButton>
                </form>
            </section>
        </AdminLayout>
    );
}
