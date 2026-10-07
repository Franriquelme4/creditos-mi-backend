<?php

namespace Database\Seeders;

use App\Models\LaboratoryStudy;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LaboratoryStudySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hematologyTests = [
            ['name' => 'Hematologia Completa', 'code' => '85031'],
            ['name' => 'Clasificación de Anemia', 'code' => '85021'],
            ['name' => 'Form. Leucocitaria', 'code' => '85009'],
            ['name' => 'Glóbulos Blancos', 'code' => '85048'],
            ['name' => 'Glóbulos Rojos', 'code' => '85041'],
            ['name' => 'Gota Gruesa', 'code' => '87207'],
            ['name' => 'Hematocrito', 'code' => '85014'],
            ['name' => 'Hemoglobina', 'code' => '85018'],
            ['name' => 'Recuento de Eosinofilos', 'code' => '85012'],
            ['name' => 'Recuento de Plaquetas', 'code' => '85595'],
            ['name' => 'Recuento de Reticulocitos', 'code' => '85044'],
            ['name' => 'Eritrosedimentación', 'code' => '85651'],
            ['name' => 'Frote Periférico, (Todos)', 'code' => '85060'],
            ['name' => 'Grupo RH', 'code' => '86900'],
            ['name' => 'Coombs Directo', 'code' => '86880'],
            ['name' => 'Coombs Indirecto', 'code' => '86886'],
        ];

        $coagulationTests = [
            ['name' => 'Fibrígeno', 'code' => '85384'],
            ['name' => 'Crioglobulina', 'code' => '82596'],
            ['name' => 'Tiempo Parcial Tromboplastina T.P.T.', 'code' => '85730'],
            ['name' => 'Tiempo de Protombina T.P.', 'code' => '85610'],
            ['name' => 'Tiempo de Sangría', 'code' => '85002'],
            ['name' => 'Crasis Sanguinea Completa', 'code' => '90000'],


        ];

        $urineTests = [
            ['name' => 'Orina Completa', 'code' => '81000'],
            ['name' => 'Calcio Orina', 'code' => '82340'],
            ['name' => 'Albumina', 'code' => '820421'],
        ];

        $stoolTests = [
            ['name' => 'Heces Completa', 'code' => '87015'],
            ['name' => 'Enema Salino', 'code' => '87177'],
            ['name' => 'P.V.A.', 'code' => '88313'],
            ['name' => 'Sangre Oculta (Guayaco)', 'code' => '82270'],
            ['name' => 'Rotavirus', 'code' => '86759'],
            ['name' => 'Antígeno de Giardia', 'code' => '86674'],
            ['name' => 'Antígeno Amebiano', 'code' => '86641'],
            ['name' => 'Helictobacter Pylori en Heces', 'code' => '866771'],
        ];

        $electrolytes = [
            ['name' => 'Calcio', 'code' => '82310'],
            ['name' => 'Cloruros', 'code' => '82435'],
            ['name' => 'Fósforo', 'code' => '84100'],
            ['name' => 'Litio', 'code' => '80178'],
            ['name' => 'Magnesio', 'code' => '83735'],
            ['name' => 'Potasio', 'code' => '84132'],
            ['name' => 'Potasio en Orina', 'code' => '84133'],
            ['name' => 'Sodio', 'code' => '84295'],
            ['name' => 'Electrolitos Completo', 'code' => '90001'],

        ];

        $enzymes = [
            ['name' => 'Aldolasa', 'code' => '82085'],
            ['name' => 'Amilasa', 'code' => '82150'],
            ['name' => 'Creatin Kinasa Fracción CK-MB', 'code' => '82553'],
            ['name' => 'Colinesterasa', 'code' => '82480'],
            ['name' => 'TGO', 'code' => '84450'],
            ['name' => 'TGP', 'code' => '84460'],
            ['name' => 'Lipasa', 'code' => '83690'],
            ['name' => 'Gamma Glutamil', 'code' => '82977'],
            ['name' => 'Fosfatasa Alcalina', 'code' => '84075'],
            ['name' => 'Fosfatasa Acida', 'code' => '84060'],
        ];

        $lipids = [
            ['name' => 'Colesterol', 'code' => '82465'],
            ['name' => 'HDL-Col', 'code' => '83718'],
            ['name' => 'LDL-Col', 'code' => '83721'],
            ['name' => 'VLDL Col', 'code' => '83719'],
            ['name' => 'Triglicéridos', 'code' => '84478'],
        ];

        $renalTests = [
            ['name' => 'Acido Urico', 'code' => '84555'],
            ['name' => 'Nitrógeno de Urea', 'code' => '84520'],
            ['name' => 'Creatinina', 'code' => '82565'],
        ];

        $pancreaticTests = [
            ['name' => 'Glucosa Ayunas', 'code' => '82947'],
            ['name' => 'Glucosa 2 HPP', 'code' => '82950'],
            ['name' => 'Hemoglobina Glicosilada', 'code' => '83036'],
            ['name' => 'Curva Tolerancia Glucosa 3 horas', 'code' => '82951'],
            ['name' => 'Curva Tolerancia Glucosa 5 horas', 'code' => '82951'],
            ['name' => 'Curva de Insulina', 'code' => '83525'],
        ];

        $hormonalTests = [
            ['name' => 'Cortisol am/pm', 'code' => '82529'],
            ['name' => 'FSH', 'code' => '83001'],
            ['name' => 'Insulina', 'code' => '83525'],
            ['name' => 'LH', 'code' => '83002'],
            ['name' => 'Prolactina', 'code' => '84146'],
            ['name' => 'Progesterona', 'code' => '84144'],
            ['name' => 'T3', 'code' => '84480'],
            ['name' => 'T4', 'code' => '84439'],
            ['name' => 'TSH', 'code' => '84443'],
            ['name' => 'Fosfatasa Acida Prostática', 'code' => '84066'],
            ['name' => 'Estradiol', 'code' => '82670'],
            ['name' => 'ACTH', 'code' => '82024'],
            ['name' => 'Gastrina', 'code' => '82941'],
            ['name' => 'Testosterona', 'code' => '84403'],
        ];

        $serology = [
            ['name' => 'Anti DNA', 'code' => '86225'],
            ['name' => 'Antiestreptolisinas', 'code' => '86060'],
            ['name' => 'Complemento (C3-C4)', 'code' => '86160'],
            ['name' => 'Factor Antinucleico', 'code' => '86038'],
            ['name' => 'Anticuerpos Tiroglubina', 'code' => '84432'],
            ['name' => 'Anticuerpos Microsomales', 'code' => '86376'],
            ['name' => 'Latex Globulina o fact. Reumatoidco', 'code' => '86431'],
            ['name' => 'RPR / V DRL cardiolipina', 'code' => '86593'],
            ['name' => 'HCG Cualitativa', 'code' => '84702'],
            ['name' => 'HCG Cuantitativa', 'code' => '847021'],
            ['name' => 'Widal', 'code' => '86768'],
            ['name' => 'Proteína C Reactiva', 'code' => '86140'],
            ['name' => 'Anti-Transglutaminasa', 'code' => '866252'],
            ['name' => 'Anti-Gliadina', 'code' => '866251'],
        ];

        $tumorMarkers = [
            ['name' => 'Antígeno Prostático Específico PSA', 'code' => '84153'],
            ['name' => 'Alfa Feto Proteínas EFP', 'code' => '82105'],
            ['name' => 'Antígeno Carcinoembronario CEA', 'code' => '82378'],
            ['name' => 'CA-125', 'code' => '86316'],
            ['name' => 'CA-15-3', 'code' => '863161'],
            ['name' => 'CA-19-9', 'code' => '863162'],
            ['name' => 'Antígeno Prostático Libre', 'code' => '841531'],
        ];

        $hepatology = [
            ['name' => 'Amonio', 'code' => '82140'],
            ['name' => 'Bilirrubina Directa', 'code' => '82255'],
            ['name' => 'Bilirrubina Total', 'code' => '82250'],
            ['name' => 'Proteínas Totales', 'code' => '84155'],
            ['name' => 'Albumina', 'code' => '82040'],
            ['name' => 'Hepatograma Completo', 'code' => '90002'],

        ];

        $drugs = [
            ['name' => 'Acido Valproico', 'code' => '80164'],
            ['name' => 'Carbamazepina', 'code' => '80156'],
            ['name' => 'Fenitoina', 'code' => '80185'],
            ['name' => 'Fenobarbital', 'code' => '80184'],
            ['name' => 'Teofilina', 'code' => '80198'],
        ];

        $infectiousDiseases = [
            ['name' => 'Digoxina', 'code' => '80162'],
            ['name' => 'Anticuerpo Amebas (HIA)', 'code' => '86753'],
            ['name' => 'Anticuerpo Rubeola IGG', 'code' => '86762'],
            ['name' => 'Anticuerpo Rubeola IGM', 'code' => '867651'],
            ['name' => 'Citomegalovirus IGG', 'code' => '86644'],
            ['name' => 'Citomegalovirus IGM', 'code' => '86645'],
            ['name' => 'FTA-abs', 'code' => '86781'],
            ['name' => 'Hepatitis B Antigeno', 'code' => '86287'],
            ['name' => 'Hepatitis B Anticuerpo', 'code' => '86291'],
            ['name' => 'Herpes Simple IGG', 'code' => '86694'],
            ['name' => 'Herpes Simple IGM', 'code' => '86695'],
            ['name' => 'Helictobacter Pylori', 'code' => '86677'],
            ['name' => 'HIV', 'code' => '86701'],
            ['name' => 'INMUNOLOGIA IGG-IGM-IGA', 'code' => '82784'],
            ['name' => 'INMUNOLOGIA IGE', 'code' => '82785'],
            ['name' => 'Huddleson', 'code' => '86622'],
            ['name' => 'Mono Test', 'code' => '86308'],
            ['name' => 'Torch IGG', 'code' => '800901'],
            ['name' => 'Torch IGM', 'code' => '800903'],
            ['name' => 'Toxoplasma IGG', 'code' => '86777'],
            ['name' => 'Toxoplasma IGM', 'code' => '86778'],
            ['name' => 'Anticuerpo Cardiolipina', 'code' => '861472'],
            ['name' => 'Dengue IGG / IGM', 'code' => '867901'],
            ['name' => 'Anticuerpo Mycoplasma', 'code' => '86738'],
        ];

        $microbiology = [
            ['name' => 'Frote/Cultivo Abceso', 'code' => '870722'],
            ['name' => 'F/C Cualquier Región', 'code' => '8707013'],
            ['name' => 'F/C Esputo Corriente', 'code' => '89359'],
            ['name' => 'F/C Garganta-Nariz', 'code' => '87060'],
            ['name' => 'F/C Heces Directo', 'code' => '87045'],
            ['name' => 'F/C Ziel Neelsen', 'code' => '87206'],
            ['name' => 'F/C Orina', 'code' => '87086'],
            ['name' => 'F/C Sangre', 'code' => '87040'],
            ['name' => 'KOH / Cultivo Hongos', 'code' => '87102'],
            ['name' => 'Clostridium Diffc', 'code' => '87230'],
            ['name' => 'F/C Ojo', 'code' => '87072'],
            ['name' => 'Frote Gram', 'code' => '87205'],
            ['name' => 'Frote Hongos', 'code' => '871021'],
        ];

        $others = [
            ['name' => 'Absorción Xilosa', 'code' => '84620'],
            ['name' => 'Acido Vanil Mándelico', 'code' => '84585'],
            ['name' => 'Campo Oscuro', 'code' => '87164'],
            ['name' => 'Cálculo Urinario', 'code' => '82360'],
            ['name' => 'Cap. de Saturación de Hierro', 'code' => '83550'],
            ['name' => 'Hierro', 'code' => '85340'],
            ['name' => 'Sudor (NA, K, CL)', 'code' => '89360'],
            ['name' => 'PANEL ALERGENOS', 'code' => '95004'],
            ['name' => 'PANEL ALIMENTICIOS', 'code' => '950042'],
        ];

        // Combinar todos los arrays en uno solo
        $allTests = array_merge(
            $hematologyTests,
            $coagulationTests,
            $urineTests,
            $stoolTests,
            $electrolytes,
            $enzymes,
            $lipids,
            $renalTests,
            $pancreaticTests,
            $hormonalTests,
            $serology,
            $tumorMarkers,
            $hepatology,
            $drugs,
            $infectiousDiseases,
            $microbiology,
            $others
        );

        foreach ($allTests as $doc) {
            LaboratoryStudy::firstOrCreate(['code'=>$doc['code']],$doc);
        }
    }
}
