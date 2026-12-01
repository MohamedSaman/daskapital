<?php

namespace App\Livewire;

use Livewire\Attributes\Computed;
use Livewire\Component;

class SolutionBuilder extends Component
{
    public string $bookkeepingCadence = 'weekly';

    public int $monthlyTxVolume = 350;

    public bool $needsXeroMigration = true;

    public string $aiAnalyticsLevel = 'executive';

    public function setCadence(string $cadence): void
    {
        if (in_array($cadence, ['monthly', 'weekly', 'daily'], true)) {
            $this->bookkeepingCadence = $cadence;
        }
    }

    public function setAiLevel(string $level): void
    {
        if (in_array($level, ['essential', 'executive', 'cfo'], true)) {
            $this->aiAnalyticsLevel = $level;
        }
    }

    public function toggleMigration(): void
    {
        $this->needsXeroMigration = ! $this->needsXeroMigration;
    }

    /**
     * Compute tailored PNG SME Service Blueprint matching index.tsx logic.
     *
     * @return array<string, mixed>
     */
    #[Computed]
    public function blueprint(): array
    {
        $cadenceMap = [
            'monthly' => [
                'label' => 'Monthly Close & GST Cycle',
                'reconciliation' => 'Monthly bank & ledger reconciliation',
                'turnaround' => 'Close within 5 business days of month-end',
            ],
            'weekly' => [
                'label' => 'Weekly Cloud Pulse',
                'reconciliation' => 'Weekly Xero bank feeds, AP/AR & payroll sync',
                'turnaround' => 'Every Friday executive cash snapshot',
            ],
            'daily' => [
                'label' => 'Daily Live Treasury & Books',
                'reconciliation' => 'Daily Xero reconciliation & multi-account monitoring',
                'turnaround' => '24-hour transaction ledger accuracy',
            ],
        ];

        $aiMap = [
            'essential' => [
                'name' => 'Core AI Management Pack',
                'features' => [
                    'Monthly plain-language P&L and cash summary',
                    'Automated GST & statutory variance check',
                ],
                'briefSample' => '“Operating cash rose 11.4% this month driven by faster debtor collections (down from 41 to 32 days). GST provision of K 18,450 is fully funded.”',
            ],
            'executive' => [
                'name' => 'Executive AI Analytics Suite',
                'features' => [
                    'Real-time cashflow forecast & anomaly alerts',
                    'Industry KPI dashboard & budget-vs-actual',
                    'Plain-language executive commentary for owners',
                ],
                'briefSample' => '“Alert: Freight & customs clearing costs spiked 14.2% above 6-month average on two shipments. Projected 90-day cash buffer remains healthy at K 245,000.”',
            ],
            'cfo' => [
                'name' => 'Outsourced Finance + Full AI Advisory',
                'features' => [
                    'Scenario modeling, board packs & tax/import-export coordination',
                    'Dedicated advisory check-ins + tech/cyber assurance guidance',
                    'Continuous AI anomaly detection across all Xero ledgers',
                ],
                'briefSample' => '“Scenario B (15% Q3 inventory expansion) maintains positive net liquidity if supplier terms extend to 45 days. Recommended FX forward cover on USD payables.”',
            ],
        ];

        $cadence = $cadenceMap[$this->bookkeepingCadence] ?? $cadenceMap['weekly'];
        $ai = $aiMap[$this->aiAnalyticsLevel] ?? $aiMap['executive'];

        $tierLabel = match (true) {
            $this->monthlyTxVolume <= 250 => 'Emerging SME Tier',
            $this->monthlyTxVolume <= 750 => 'Growth Enterprise Tier',
            default => 'Multi-Unit Commercial Tier',
        };

        return [
            'cadence' => $cadence,
            'ai' => $ai,
            'tierLabel' => $tierLabel,
            'setupNote' => $this->needsXeroMigration
                ? 'Includes full Xero Setup, Chart of Accounts design & historical clean-up'
                : 'Direct connection to your existing Xero organisation',
        ];
    }

    public function requestProposal(): void
    {
        $blueprint = $this->blueprint;

        $this->dispatch('open-consultation',
            topic: "{$blueprint['tierLabel']}: {$blueprint['cadence']['label']} ({$this->monthlyTxVolume} tx/mo)",
            blueprint: [
                'tierLabel' => $blueprint['tierLabel'],
                'cadenceLabel' => $blueprint['cadence']['label'],
                'aiName' => $blueprint['ai']['name'],
                'monthlyTxVolume' => $this->monthlyTxVolume,
                'needsXeroMigration' => $this->needsXeroMigration,
            ],
        );

        $this->js("window.openNativeModal('consultation-dialog')");
    }

    public function render()
    {
        return view('livewire.solution-builder');
    }
}
