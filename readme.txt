=== Gestor de Eventos ===
Contributors: leandro
Stable tag: 1.0.0
Requires at least: 6.0
Tested up to: 6.6
Requires PHP: 8.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: eventos, cpt, acf, shortcode

== Description ==
Plugin simples para criar e apresentar eventos no WordPress.

== Installation ==
1. Instalar e ativar o plugin **Advanced Custom Fields**.
2. Instalar o plugin **Gestor de Eventos**.
3. Ativar o plugin → **Gestor de Eventos**.
4. Criar eventos no menu **Eventos**.
5. Inserir o shortcode numa página:

   - Para mostrar os próximos eventos (limite padrão = 9):
     [eventos_futuros]

   - Para mostrar um número específico de eventos (exemplo: 6):
     [eventos_futuros limite="6"]

== FAQ ==
= Não aparecem eventos =
Só são listados eventos com data igual ou superior a hoje (campo `data_evento` em formato Ymd).

= Dá 404 ao abrir um evento =
Ir a *Definições → Ligações permanentes* e clicar **Guardar** para atualizar as regras.

== Changelog ==
= 1.0.0 =
