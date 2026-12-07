<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Language strings for availability_playerhud (Brazilian Portuguese).
 *
 * @package    availability_playerhud
 * @copyright  2026 Jean Lúcio
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['description'] = 'Permitir acesso baseado em Nível, Itens ou Personagem no PlayerHUD.';
$string['empty'] = 'Nenhum item encontrado';
$string['error_block_missing'] = 'Bloco PlayerHUD não encontrado neste curso.';
$string['error_selectclass'] = 'Você precisa escolher um personagem.';
$string['error_selectitem'] = 'Você precisa escolher um item.';
$string['itemdisabled'] = '{$a} (desativado)';
$string['label_class_select'] = 'Personagem necessário:';
$string['label_item_op'] = 'Comparação:';
$string['label_item_qty'] = 'Quantidade:';
$string['label_item_select'] = 'Item necessário:';
$string['label_min_level'] = 'Nível necessário:';
$string['label_type'] = 'Tipo:';
$string['missing'] = '(Faltam dados)';
$string['op_atleast'] = 'pelo menos';
$string['op_equal'] = 'exatamente';
$string['op_less'] = 'menos que';
$string['op_more'] = 'mais que';
$string['op_text_atleast'] = 'pelo menos';
$string['op_text_equal'] = 'exatamente';
$string['op_text_less'] = 'menos que';
$string['op_text_more'] = 'mais que';
$string['option_class'] = 'Personagem';
$string['option_gamification'] = 'Gamificação Ativa';
$string['option_item'] = 'Possuir Item';
$string['option_level'] = 'Nível Mínimo';
$string['pluginname'] = 'Condição de Disponibilidade PlayerHUD';
$string['privacy:metadata'] = 'A Condição de Disponibilidade PlayerHUD não armazena nenhum dado pessoal.';
$string['requires_class'] = 'Seu personagem deve ser <strong>{$a}</strong>.';
$string['requires_gamification_active'] = 'Você precisa ter a <strong>gamificação ativa</strong>.';
$string['requires_item'] = 'Você precisa ter <strong>{$a->op} {$a->qty}x {$a->item}</strong>.';
$string['requires_level'] = 'Você precisa alcançar o <strong>Nível {$a}</strong>.';
$string['requires_not_class'] = 'Seu personagem não deve ser <strong>{$a}</strong>.';
$string['requires_not_gamification_active'] = 'Você não deve ter a <strong>gamificação ativa</strong>.';
$string['requires_not_item'] = 'Você não deve ter <strong>{$a->op} {$a->qty}x {$a->item}</strong>.';
$string['requires_not_level'] = 'Você não deve ter alcançado o <strong>Nível {$a}</strong>.';
$string['title'] = 'PlayerHUD';
