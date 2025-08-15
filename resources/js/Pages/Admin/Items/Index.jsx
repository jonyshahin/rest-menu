import { Link, usePage } from '@inertiajs/react';

export default function Index() {
  const { items } = usePage().props;
  return (
    <div className="p-6">
      <div className="flex justify-between items-center mb-4">
        <h1 className="text-xl font-semibold">Items</h1>
        <Link href="/admin/items/create" className="px-3 py-2 border rounded">New Item</Link>
      </div>
      <div className="space-y-2">
        {items.data.map(it => (
          <div key={it.id} className="p-3 border rounded flex justify-between">
            <div>
              <div className="font-medium">{it.name}</div>
              <div className="text-sm opacity-70">{it.slug}</div>
            </div>
            <Link href={`/admin/items/${it.id}/edit`} className="underline">Edit</Link>
          </div>
        ))}
      </div>
    </div>
  );
}
