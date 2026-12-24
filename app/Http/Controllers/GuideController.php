<?php

namespace App\Http\Controllers;

use App\Catalogue;
use App\Guide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class GuideController extends Controller
{
    public function index()
    {
        $guides = Schema::hasTable('guides') ? Guide::publies()->paginate(9) : collect();
        return view('guides.index', ['guides'=>$guides,'heading'=>'Conseils & Guides de voyage']);
    }

    public function show($slug)
    {
        abort_unless(Schema::hasTable('guides'),404);
        $id = DB::table('guide_aliases')->where('slug',$slug)->value('guide_id');
        if ($id) return redirect('/guides/'.Guide::publies()->findOrFail($id)->slug,301);
        return $this->article(Guide::publies()->where('slug',$slug)->firstOrFail());
    }

    private function article(Guide $article)
    {
        $voyages = Catalogue::voyages()->get()->filter(fn ($s) => $s->dates->isNotEmpty()
            && (in_array($s->id,$article->offres) || Catalogue::regions($s->id)->contains($article->destination)))
            ->sortByDesc(fn ($s)=>in_array($s->id,$article->offres))->take(3);
        return view('guides.article',compact('article','voyages')+['heading'=>$article->titre,
            'title'=>$article->seo,'description'=>$article->description,'photo'=>$article->photo]);
    }

    private function authorizeEditor()
    {
        abort_unless(in_array(auth()->user()?->role,['admin','manager','editeur'],true),403);
        abort_unless(Schema::hasTable('guides'),503,'Migration du catalogue requise.');
    }

    public function edit($id = null)
    {
        $this->authorizeEditor();
        $guide = $id ? Guide::findOrFail($id) : new Guide();
        return view('guides.edit', ['guide'=>$guide,'guides'=>Guide::latest('updated_at')->get(),
            'voyages'=>Catalogue::voyages()->get()]);
    }

    public function save(Request $request, $id = null)
    {
        $this->authorizeEditor();
        $guide = $id ? Guide::findOrFail($id) : new Guide();
        $data = $request->validate([
            'slug'=>['required','max:150','regex:/^[a-z0-9]+(-[a-z0-9]+)*$/',Rule::unique('guides')->ignore($guide),
                Rule::unique('guide_aliases','slug')->where(fn ($q)=>$q->where('guide_id','!=',$guide->id ?? 0))],
            'titre'=>'required|string|max:180','resume'=>'required|string|max:500','contenu'=>'required|string|max:80000',
            'photo'=>[($guide->exists ? 'nullable':'required'),'image','mimes:webp','max:3072','dimensions:max_width=4096,max_height=4096'],
            'alt'=>'required|string|max:200','categorie'=>['required',Rule::in(Guide::CATEGORIES)],
            'auteur'=>'required|string|max:120','destination'=>['required',Rule::in(array_keys(config('voyages.destinations')))],
            'seo'=>'required|string|max:60','description'=>'required|string|max:150','offres'=>'array|max:3',
            'offres.*'=>'integer|exists:sejours,id','published_at'=>'nullable|date',
            'action'=>'required|in:publier,apercu,brouillon',
        ]);
        $action = $data['action'];
        unset($data['action'],$data['photo']);
        $data['offres'] = $data['offres'] ?? [];
        if ($file = $request->file('photo')) {
            $name = $data['slug'].'-'.bin2hex(random_bytes(8)).'.webp';
            $file->move(public_path('images/guides'),$name);
            $data['photo'] = '/images/guides/'.$name;
        }
        $previous = $guide->slug;
        $data['published_at'] = $action === 'brouillon' ? null : ($data['published_at'] ?? now());
        $guide->fill($data);
        if ($action === 'apercu') return $this->article($guide);
        DB::transaction(function () use ($guide,$previous) {
            $guide->save();
            DB::table('guide_aliases')->where('guide_id',$guide->id)->where('slug',$guide->slug)->delete();
            if ($previous && $previous !== $guide->slug) {
                DB::table('guide_aliases')->insert(['slug'=>$previous,'guide_id'=>$guide->id]);
            }
        });
        return redirect('/gestion/guides/'.$guide->id)->with('status','Guide enregistré');
    }
}
