import AdminLayout from '@/Layouts/AdminLayout';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import { Head, router, useForm } from '@inertiajs/react';
import { useState } from 'react';

export default function Index({ members, filters, pointsPerCurrency }) {
    const [awardMember, setAwardMember] = useState(null);
    const [search, setSearch] = useState(filters.search || '');

    const createForm = useForm({
        name: '',
        phone: '',
        email: '',
        password: '',
    });

    const awardForm = useForm({
        bill_amount: '',
        note: '',
    });

    const submitCreate = (e) => {
        e.preventDefault();
        createForm.post(route('admin.members.store'), {
            onSuccess: () => createForm.reset(),
        });
    };

    const submitAward = (e) => {
        e.preventDefault();
        if (!awardMember) return;
        awardForm.post(route('admin.members.award', awardMember.id), {
            onSuccess: () => {
                awardForm.reset();
                setAwardMember(null);
            },
        });
    };

    const estimatedPoints = Math.floor(Number(awardForm.data.bill_amount || 0) * Number(pointsPerCurrency || 1));

    return (
        <AdminLayout title="Members">
            <Head title="Members" />

            <div className="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <form
                    onSubmit={(e) => {
                        e.preventDefault();
                        router.get(route('admin.members.index'), { search }, { preserveState: true });
                    }}
                    className="flex gap-2"
                >
                    <TextInput
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Search name, phone, member code"
                        className="w-72"
                    />
                    <PrimaryButton>Search</PrimaryButton>
                </form>
                <div className="text-sm text-slate-500">
                    Rate: {pointsPerCurrency} point(s) per currency unit
                </div>
            </div>

            <div className="grid gap-6 xl:grid-cols-3">
                <section className="xl:col-span-2 rounded-2xl bg-white p-5 shadow-sm">
                    <h2 className="text-lg font-semibold">Member list</h2>
                    <div className="mt-4 overflow-x-auto">
                        <table className="min-w-full text-left text-sm">
                            <thead className="border-b text-slate-500">
                                <tr>
                                    <th className="py-2 pr-3">Name</th>
                                    <th className="py-2 pr-3">Code</th>
                                    <th className="py-2 pr-3">Phone</th>
                                    <th className="py-2 pr-3">Points</th>
                                    <th className="py-2">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                {members.data.map((member) => (
                                    <tr key={member.id} className="border-b border-slate-100">
                                        <td className="py-3 pr-3 font-medium">{member.name}</td>
                                        <td className="py-3 pr-3">{member.member_code}</td>
                                        <td className="py-3 pr-3">{member.phone}</td>
                                        <td className="py-3 pr-3">{member.points_balance}</td>
                                        <td className="py-3">
                                            <button
                                                type="button"
                                                onClick={() => {
                                                    setAwardMember(member);
                                                    awardForm.reset();
                                                }}
                                                className="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white"
                                            >
                                                Award points
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </section>

                <section className="space-y-6">
                    <div className="rounded-2xl bg-white p-5 shadow-sm">
                        <h2 className="text-lg font-semibold">Create member</h2>
                        <form onSubmit={submitCreate} className="mt-4 space-y-3">
                            <div>
                                <InputLabel value="Name" />
                                <TextInput className="mt-1 w-full" value={createForm.data.name} onChange={(e) => createForm.setData('name', e.target.value)} />
                                <InputError message={createForm.errors.name} />
                            </div>
                            <div>
                                <InputLabel value="Phone" />
                                <TextInput className="mt-1 w-full" value={createForm.data.phone} onChange={(e) => createForm.setData('phone', e.target.value)} />
                                <InputError message={createForm.errors.phone} />
                            </div>
                            <div>
                                <InputLabel value="Email (optional)" />
                                <TextInput className="mt-1 w-full" value={createForm.data.email} onChange={(e) => createForm.setData('email', e.target.value)} />
                                <InputError message={createForm.errors.email} />
                            </div>
                            <div>
                                <InputLabel value="Password" />
                                <TextInput type="password" className="mt-1 w-full" value={createForm.data.password} onChange={(e) => createForm.setData('password', e.target.value)} />
                                <InputError message={createForm.errors.password} />
                            </div>
                            <PrimaryButton disabled={createForm.processing}>Create</PrimaryButton>
                        </form>
                    </div>

                    {awardMember && (
                        <div className="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm">
                            <h2 className="text-lg font-semibold">Award points</h2>
                            <p className="mt-1 text-sm text-slate-500">
                                {awardMember.name} · {awardMember.member_code}
                            </p>
                            <form onSubmit={submitAward} className="mt-4 space-y-3">
                                <div>
                                    <InputLabel value="Bill amount" />
                                    <TextInput
                                        type="number"
                                        step="0.01"
                                        className="mt-1 w-full"
                                        value={awardForm.data.bill_amount}
                                        onChange={(e) => awardForm.setData('bill_amount', e.target.value)}
                                    />
                                    <InputError message={awardForm.errors.bill_amount} />
                                </div>
                                <div>
                                    <InputLabel value="Note (optional)" />
                                    <TextInput className="mt-1 w-full" value={awardForm.data.note} onChange={(e) => awardForm.setData('note', e.target.value)} />
                                </div>
                                <div className="rounded-lg bg-slate-50 px-3 py-2 text-sm">
                                    Estimated points: <strong>{estimatedPoints}</strong>
                                </div>
                                <div className="flex gap-2">
                                    <PrimaryButton disabled={awardForm.processing}>Award</PrimaryButton>
                                    <button type="button" className="rounded-lg px-3 py-2 text-sm text-slate-600" onClick={() => setAwardMember(null)}>
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    )}
                </section>
            </div>
        </AdminLayout>
    );
}
