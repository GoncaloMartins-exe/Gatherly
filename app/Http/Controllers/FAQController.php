<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FAQController extends Controller
{
    public function index()
    {
        $categories = [
            ['name' => '<i class="bi bi-calendar-check"></i> Gestão de Eventos',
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
                        'question' => 'Posso limitar o número de participantes num evento?',
                        'answer' => 
                        '<p>Sim! Durante a criação do evento, pode definir o número máximo de participantes permitido. 
                            Além disso, poderá alterar este valor a qualquer momento utilizando a funcionalidade <b>“Editar Evento”</b>. 
                            Esta opção permite-lhe gerir a lotação do evento de forma flexível, garantindo que não exceda a capacidade disponível.</p>'
                    ],
                    [
                        'question' => 'Como posso oferecer bilhetes gratuitos?',
                        'answer' => 
                        '<p>Sendo o(a) organizador(a) de um evento, pode adicionar diretamente um utilizador ao seu evento utilizando o email deste. Ao fazê-lo, estará a oferecer um bilhete ao utilizador e a adicioná-lo ao evento sem qualquer custo adicional. O utilizador receberá uma notificação a informar que foi adicionado ao evento, sem necessidade de aceitar convite.</p>'
                    ],
                    [
                        'question' => 'É possível restringir bilhetes a convidados específicos?',
                        'answer' => 
                        '<p>Sim, é possível restringir os bilhetes a convidados específicos.</p>
                         
                        <p>Para isso, deverá:
                            <ol>
                                <li>Definir o evento como privado durante a sua criação, ou alterar a visibilidade de um evento existente através da funcionalidade <b>“Editar Evento”</b>.</li>
                                <li>Distribuir convites apenas para os utilizadores que pretende que participem.</li>
                            </ol>
                        </p>
                         
                        <p>Desta forma, apenas os utilizadores convidados poderão aceder ao evento. Se o evento for pago, os convidados terão de adquirir um bilhete, a menos que o organizador lhes ofereça um bilhete gratuito.</p>'
                    ],
                ],
            ],
            ['name' => '<i class="bi bi-tag"></i> Pagamentos',
                'faqs' => [
                    [
                        'question' => 'Que métodos de pagamento são suportados?',
                        'answer' => 
                        '<p>O pagamento de eventos na Gatherly aceita <b>cartões de crédito e débito</b> (Visa, Mastercard, American Express) e também através do <b>MB WAY</b>. Todos os pagamentos são processados de forma segura e os teus dados financeiros estão protegidos.</p>'
                    ],
                    [
                        'question' => 'Posso pagar parte do bilhete e depois completar o pagamento mais tarde?',
                        'answer' => 
                        '<p>Não, o pagamento de eventos na Gatherly só pode ser efectuado <b>num único pagamento</b>.</p>
                        <p>Em casos excepcionais, participantes ou organizadores podem acordar entre si formas alternativas de pagamento.</p>
                        <p><b class="text-danger">Atenção:</b> A Gatherly <b>não se responsabiliza por quaisquer transações realizadas fora da aplicação</b> e recomenda fortemente que <b>não efetue pagamentos fora da plataforma</b>, garantindo maior segurança para todos os envolvidos.</p>'
                    ],
                    [
                        'question' => 'Posso oferecer um bilhete a outra pessoa?',
                        'answer' => 
                        '<p>Os bilhetes na Gatherly estão <b>associados à sua conta pessoal e ao email</b> que utilizou para os adquirir.  
                            Por consequência, cada bilhete é <b>pessoal e intransmissível</b>, permitindo apenas a participação do titular no evento.
                        </p>
                        
                        <p>Em casos excepcionais, os participantes podem combinar entre si a transferência de bilhetes fora da aplicação.</p>
                        <p><b class="text-danger">Atenção:</b> A Gatherly <b>não se responsabiliza por qualquer transação realizada fora da plataforma</b> e recomenda que todos os bilhetes sejam utilizados através da aplicação para garantir segurança.</p>'
                    ],
                ],
            ],
            ['name' => '<i class="bi bi-people"></i> Participantes',
                'faqs' => [
                    [
                        'question' => 'O que os participantes podem fazer na página do evento?',
                        'answer' => 
                        '<p>Os participantes de um evento podem realizar as seguintes ações na página do evento:
                            <ul>
                                <li>Comentar na área de comentários.</li>
                                <li>Votar nas sondagens ou votações criadas pelo organizador.</li>
                                <li>Dar “like” ou “dislike” nos comentários de outros utilizadores.</li>
                                <li>Convidar outros utilizadores para o evento.</li>
                            </ul>
                        </p>'
                    ],
                    [
                        'question' => 'Como posso entrar num evento?',
                        'answer' => 
                        '<p>Pode encontrar eventos públicos na Gatherly através da área “Explorar” ou pesquisando pelo nome do evento. Além disso, poderá participar em eventos para os quais tenha sido convidado por outro utilizador.</p>'
                    ],
                    [
                        'question' => 'Como removo um participante de um evento?',
                        'answer' => '<p>Resposta Exemplo2</p>'
                    ],
                    [
                        'question' => 'Como configuro a capacidade máxima de um evento?',
                        'answer' => '<p>Resposta Exemplo2</p>'
                    ],
                ],
            ],
        ];

        return view('pages.faq', compact('categories'));
    }
}
