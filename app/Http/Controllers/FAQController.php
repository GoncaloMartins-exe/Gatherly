<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FAQController extends Controller
{
    public function index()
    {
        $categories = [
            ['name' => '<i class="bi bi-calendar-x"></i> Gestão de Eventos',
                'faqs' => [
                    [
                        'question' => 'Como crio um novo evento?',
                        'answer' =>
                        '<p>Certifique-se de que está autenticado na sua conta, uma vez que esta funcionalidade apenas está disponível para utilizadores registados.</p>
                        
                        <p>Para criar um evento, basta clicar no botão <strong>"Criar Evento"</strong> no topo da página.
                           Isso irá redirecionar-te para a página de criação de um novo evento.<br>
                           Também pode <strong><a href="/events/create">clicar aqui</a></strong> para aceder diretamente à criação do evento.<br>
                        </p>
                         
                        <p>Para concluir a criação do evento, terá de providenciar as seguintes informações:
                            <ul>
                                <li>Título</li>
                                <li>Descrição</li>
                                <li>Categoria(s)</li>
                                <li>Imagem de Capa (opcional)</li>
                                <li>Data e hora</li>
                                <li>Localização</li>
                                <li>Configurações gerais (capacidade, preço e visibilidade)</li>
                            </ul>
                        <p>'
                    ],
                    [
                        'question' => 'Como edito as informações de um evento?',
                        'answer' => 
                        '<p>Para editar as informações de um determinado evento, deverá seguir os seguintes passos:
                            <ol>
                                <li>Aceda à página <strong><a href="/my-events">"Meus Eventos"</a></strong>, vá à aba <strong>"Organizados"</strong> e selecione o evento que pretende editar.</li>
                                <li>Na parte inferior direita da página do evento, encontrará o botão <strong>"Editar Evento"</strong>.</li>
                                <li>Depois de clicar nesse botão, poderá alterar todos os detalhes do evento. Para guardar as mudanças, basta clicar em <strong>“Guardar Alterações”</strong>.</li>
                            </ol>
                        </p>'
                    ],
                    [
                        'question' => 'Como cancelo um evento já publicado?',
                        'answer' => 
                        '<p>Para cancelar um evento, deverá seguir os seguintes passos:
                            <ol>
                                <li>Aceda à página <strong><a href="/my-events">"Meus Eventos"</a></strong>, vá à aba <strong>"Organizados"</strong> e selecione o evento que pretende cancelar.</li>
                                <li>Na parte inferior direita da página do evento, encontrará o botão <strong>"Cancelar Evento"</strong>.</li>
                                <li>Após clicar nesse botão, o evento será imediatamente cancelado. Quando isso acontecer:
                                    <ul>
                                        <li>Os utilizadores deixarão de poder inscrever-se ou participar no evento;</li>
                                        <li>Todas as votações associadas serão automaticamente encerradas;</li>
                                        <li>Os participantes deixarão de conseguir publicar comentários no evento.</li>
                                    </ul>
                                </li>
                            </ol>
                        </p>
                        
                        <p><b class="text-danger">Atenção:</b> Esta ação é permanente e <b>não pode ser revertida</b> após a confirmação.</p>'
                    ],
                    [
                        'question' => 'Como adiciono participantes ao meu evento?',
                        'answer' => 
                        '<p>Para adicionar ou convidar participantes para um evento, é importante que saiba o endereço de email do utilizador que pretende adicionar ou convidar.</p>
                        
                        <p>Deverá seguir os seguintes passos:
                            <ul>
                                <li>Aceda à página de qualquer evento que esteja a organizar ou no qual participe.</li>
                                <li>Clique no botão <b>“Convidar”</b>, localizado no lado direito da página do evento.</li>
                                <li>Introduza o email da pessoa que pretende convidar ou adicionar ao evento.</li>
                            </ul>
                        </p>
                        
                        <p>Os organizadores do evento podem ainda atribuir bilhetes diretamente a utilizadores, adicionando-os ao evento sem necessidade de envio de convite.</p>
                        
                        <p>O utilizador receberá uma notificação a informar que foi adicionado ou convidado para o evento. Se for convidado, poderá optar por aceitar ou recusar o convite.</p>'
                    ],
                ],
            ],
            ['name' => '<i class="bi bi-ticket-detailed"></i> Tickets e Inscrições',
                'faqs' => [
                    [
                        'question' => 'Pergunta exemplo',
                        'answer' => '<p>Resposta exemplo</p>'
                    ],
                    [
                        'question' => 'Pergunta Exemplo2',
                        'answer' => '<p>Resposta Exemplo2</p>'
                    ],
                ],
            ],
            ['name' => '<i class="bi bi-tag"></i> Pagamentos e Faturação',
                'faqs' => [
                    [
                        'question' => 'Pergunta exemplo',
                        'answer' => '<p>Resposta exemplo</p>'
                    ],
                    [
                        'question' => 'Pergunta Exemplo2',
                        'answer' => '<p>Resposta Exemplo2</p>'
                    ],
                ],
            ],
            ['name' => '<i class="bi bi-people"></i> Participantes',
                'faqs' => [
                    [
                        'question' => 'O que os participantes podem fazer na página do evento?',
                        'answer' => '<p>Resposta exemplo</p>'
                    ],
                    [
                        'question' => 'Pergunta Exemplo2',
                        'answer' => '<p>Resposta Exemplo2</p>'
                    ],
                ],
            ],
        ];

        return view('pages.faq', compact('categories'));
    }
}
