<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

use App\Mail\UsuarioPendenteMail;
use Illuminate\Support\Facades\Mail;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::all();
        return view('index', compact('usuarios'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {    $request->validate([
        'nome' => 'required|string|max:255',
        'email' => 'required|email|unique:usuarios,email',
        'cargo' => 'required|string|max:255',
        'foto' => 'nullable|file|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $dados = $request->all();

    if ($request->hasFile('foto')) {
        $foto = $request->file('foto');
        $nomeArquivo = time() . '_' . $foto->getClientOriginalName();
        $caminho = $foto->storeAs('fotos', $nomeArquivo, 'public');
        $dados['foto'] = $caminho;
    }

    // Cria o usuário e salva no banco
    $usuario = Usuario::create($dados);

    // ✅ Envia o email com o model (e não com o array)
    Mail::to('thiagohsa@hotmail.com')->send(new UsuarioPendenteMail($usuario));

    return redirect()->route('usuarios.index')->with('success', 'Usuário cadastrado com sucesso!');
    }

    public function edit(Usuario $usuario)
    {
        return view('edit', compact('usuario'));
    }

    public function update(Request $request, Usuario $usuario)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:usuarios,email,' . $usuario->id,
            'cargo' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    
        $dados = $request->all();
    
        if ($request->hasFile('foto')) {
            // Remove imagem antiga se existir
            if ($usuario->foto && \Storage::disk('public')->exists($usuario->foto)) {
                \Storage::disk('public')->delete($usuario->foto);
            }
    
            $foto = $request->file('foto');
            $nomeArquivo = time() . '_' . $foto->getClientOriginalName();
            $caminho = $foto->storeAs('fotos', $nomeArquivo, 'public');
            $dados['foto'] = $caminho;
        }
    
        $usuario->update($dados);

        Mail::to('thiagohsa2010@gmail.com')->send(new UsuarioPendenteMail($usuario));
    
        return redirect()->route('usuarios.index')->with('success', 'Usuário atualizado com sucesso!');
    }
    /*
    public function up()
{
    Schema::table('usuarios', function (Blueprint $table) {
        $table->string('status')->default('pendente')->after('foto');
        $table->text('justificativa_rejeicao')->nullable()->after('status');
        $table->timestamp('data_rejeicao')->nullable()->after('justificativa_rejeicao');
        
    });
}   */
    public function up()
{
    Schema::table('usuarios', function (Blueprint $table) {
        $table->text('justificativa')->nullable();
        $table->timestamp('reprovado_em')->nullable();
    });
}

    public function destroy(Usuario $usuario)
    {
        $usuario->delete();

        return redirect()->route('usuarios.index')->with('success', 'Usuário excluído com sucesso!');
    }

    public function aprovar($id)
{
    $usuario = Usuario::findOrFail($id);
    $usuario->status = 'aprovado';
    $usuario->save();

    return redirect()->route('usuarios.index')->with('success', 'Usuário aprovado com sucesso.');
}
/*
public function reprovarForm($id)
{
    $usuario = Usuario::findOrFail($id);
    return view('usuarios.reprovar', compact('usuario'));
}

public function reprovar(Request $request, $id)
{
    $request->validate([
        'justificativa' => 'required|string',
    ]);

    $usuario = Usuario::findOrFail($id);
    $usuario->status = 'reprovado';
    $usuario->justificativa_rejeicao = $request->justificativa;
    $usuario->data_rejeicao = now();
    $usuario->save();

    return redirect()->route('usuarios.index')->with('success', 'Usuário reprovado com justificativa.');
}
*/

// Mostra o formulário de reprovação
public function reprovarForm($id)
{
    $usuario = Usuario::findOrFail($id);
    return view('usuarios.reprovar', compact('usuario'));
}

// Salva a justificativa e marca como reprovado
public function reprovarSalvar(Request $request, $id)
{
    $request->validate([
        'justificativa' => 'required|string',
    ]);

    $usuario = Usuario::findOrFail($id);
    $usuario->status = 'reprovado';
    $usuario->justificativa = $request->justificativa;
    $usuario->reprovado_em = now();
    $usuario->save();

    return redirect()->route('usuarios.index')->with('success', 'Usuário reprovado com sucesso.');
}

public function relatorio(Request $request)
{
    $status = $request->input('status'); // 'aprovado', 'reprovado' ou null

    $usuarios = Usuario::query();

    if ($status) {
        $usuarios->where('status', $status);
    }

    $usuarios = $usuarios->orderBy('nome')->get();

    return view('usuarios.relatorio', compact('usuarios', 'status'));
}
   
}
