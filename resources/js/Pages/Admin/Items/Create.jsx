import { useForm, Link } from '@inertiajs/react';

export default function Create() {
  const { data, setData, post, processing, errors } = useForm({
    name:'', slug:'', description:'', base_price:0, tags:[], images:[], variants:[]
  });

  const submit = (e) => {
    e.preventDefault();
    post('/admin/items');
  };

  return (
    <form onSubmit={submit} className="p-6 max-w-2xl space-y-4">
      <h1 className="text-xl font-semibold">New Item</h1>
      <input className="border p-2 w-full" placeholder="Name" value={data.name} onChange={e=>setData('name', e.target.value)} />
      <input className="border p-2 w-full" placeholder="Slug" value={data.slug} onChange={e=>setData('slug', e.target.value)} />
      <textarea className="border p-2 w-full" placeholder="Description" value={data.description} onChange={e=>setData('description', e.target.value)} />
      <input className="border p-2 w-full" type="number" step="0.01" placeholder="Base price" value={data.base_price} onChange={e=>setData('base_price', e.target.value)} />
      <input type="file" multiple onChange={(e)=>setData('images', Array.from(e.target.files))} />
      {errors.name && <div className="text-red-600">{errors.name}</div>}
      <div className="flex gap-2">
        <button disabled={processing} className="px-4 py-2 border rounded">Save</button>
        <Link href="/admin/items" className="px-4 py-2">Cancel</Link>
      </div>
    </form>
  );
}
