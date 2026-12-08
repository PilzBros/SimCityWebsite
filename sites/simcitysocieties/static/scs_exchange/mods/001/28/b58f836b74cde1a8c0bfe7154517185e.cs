using System;
using TMill.SC5M;

using BuildingScripts.Utilities;
using System.Collections.Generic;

namespace BuildingScripts
{
    class Maintenance : BaseAbility
    {
        private static int sDefaultHour = 9;

        private int mPercentage;
        private int mDamage;
        private int mHour;

        public override void Init(CS_UnitBuilding inBuilding, AbilityScriptData inScriptData)
        {
            base.Init(inBuilding, inScriptData);

            AbilityParametersMap paramMap = new AbilityParametersMap(mScriptData.mParamsDict);
            mHour = paramMap.GetParamAsInt(AbilityParametersTypes.sHour, sDefaultHour);
            mPercentage = paramMap.GetParamAsInt(AbilityParametersTypes.sPercent);
            mDamage = paramMap.GetParamAsInt(AbilityParametersTypes.sAmount);
        }

        public override void OnActivate()
        {
            mBuilding.GetBuildingAbilityScript().RegisterAtHour(mHour, mScriptData);
        }
        public override void OnDeactivate()
        {
            mBuilding.GetBuildingAbilityScript().UnregisterAtHour(mHour, mScriptData);
        }

        public override void AtHour()
        {
            if (!mBuilding.Functional)
                return;

            int amount = (int)(DisasterControl.GetCashValue(mBuilding) * mPercentage / 100.0f);
            if (CS_Player.GetCurrentMoney() - amount < 0)
                mBuilding.ModifyDamage(mDamage);
            else
                CS_Player.ModifyCurrentMoney(amount, false, TTreasuryType.kTreasuryTypeConstruction);
        }
    }
}